<?php
// app/services/ServicePaiement.php
// Service d'intégration des API MTN MoMo et Moov Money (Bénin)

class ServicePaiement
{
    private array $config;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../../config/paiement.php';
    }

    /**
     * Initie un paiement selon la méthode choisie.
     * Retourne un tableau avec 'succes', 'reference', 'message'.
     */
    public function initierPaiement(string $methode, string $telephone, int $montant, string $reference_commande): array
    {
        return match ($methode) {
            'mtn_momo'  => $this->paiementMTNMoMo($telephone, $montant, $reference_commande),
            'moov_money'=> $this->paiementMoovMoney($telephone, $montant, $reference_commande),
            'kkiapay'   => $this->paiementKkiaPay($reference_commande),
            'especes'   => $this->paiementEspeces($reference_commande),
            default     => ['succes' => false, 'message' => 'Méthode de paiement inconnue.'],
        };
    }

    /**
     * MTN MoMo — Request to Pay (Collection API)
     * Docs : https://developers.mtn.com/docs/api/momo-collection
     */
    private function paiementMTNMoMo(string $telephone, int $montant, string $reference_commande): array
    {
        $cfg = $this->config['mtn_momo'];
        $ref = $cfg['reference_prefix'] . $reference_commande;

        if (empty($cfg['subscription_key'])) {
            // Mode démo / développement : pas de clé API configurée
            return [
                'succes'      => true,
                'reference'   => $ref,
                'message'     => 'Paiement MTN MoMo simulé.',
                'type'        => 'simulation',
            ];
        }

        try {
            // 1. Authentification OAuth2
            $token = $this->obtenirTokenMTN($cfg);
            if (!$token) {
                return ['succes' => false, 'message' => 'Authentification MTN MoMo échouée.'];
            }

            // 2. Initier la requête de paiement
            $uuid = $this->genererUUID();
            $ch = curl_init($cfg['collection_url']);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => [
                    'Authorization: Bearer ' . $token,
                    'X-Reference-Id: ' . $uuid,
                    'X-Target-Environment: ' . $cfg['environment'],
                    'Content-Type: application/json',
                    'Ocp-Apim-Subscription-Key: ' . $cfg['subscription_key'],
                ],
                CURLOPT_POSTFIELDS     => json_encode([
                    'amount'    => (string)$montant,
                    'currency'  => 'EUR',         // Le sandbox MTN utilise EUR
                    'externalId'=> $reference_commande,
                    'payer'     => ['partyIdType' => 'MSISDN', 'partyId' => $telephone],
                    'payerMessage' => 'Poulet Chic — Commande ' . $reference_commande,
                    'payeeNote'    => 'Paiement commande ' . $reference_commande,
                ]),
            ]);
            $reponse = curl_exec($ch);
            $code    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($code === 202) {
                return [
                    'succes'      => true,
                    'reference'   => $ref,
                    'uuid'        => $uuid,
                    'message'     => 'Requête de paiement MTN MoMo envoyée.',
                    'type'        => 'collection',
                ];
            }

            error_log('[Paiement MTN] HTTP ' . $code . ' : ' . $reponse);
            return ['succes' => false, 'message' => 'Erreur API MTN MoMo (code ' . $code . ').'];

        } catch (Exception $e) {
            error_log('[Paiement MTN] Exception : ' . $e->getMessage());
            return ['succes' => false, 'message' => 'Erreur technique MTN MoMo.'];
        }
    }

    /**
     * Moov Money — API de paiement
     */
    private function paiementMoovMoney(string $telephone, int $montant, string $reference_commande): array
    {
        $cfg = $this->config['moov_money'];
        $ref = $cfg['reference_prefix'] . $reference_commande;

        if (empty($cfg['api_key'])) {
            // Mode démo
            return [
                'succes'      => true,
                'reference'   => $ref,
                'message'     => 'Paiement Moov Money simulé.',
                'type'        => 'simulation',
            ];
        }

        try {
            // 1. Token
            $token = $this->obtenirTokenMoov($cfg);
            if (!$token) {
                return ['succes' => false, 'message' => 'Authentification Moov Money échouée.'];
            }

            // 2. Initier paiement
            $ch = curl_init($cfg['payment_url']);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => [
                    'Authorization: Bearer ' . $token,
                    'Content-Type: application/json',
                    'X-Api-Key: ' . $cfg['api_key'],
                ],
                CURLOPT_POSTFIELDS     => json_encode([
                    'amount'        => $montant,
                    'currency'      => 'XOF',
                    'msisdn'        => $telephone,
                    'reference'     => $reference_commande,
                    'description'   => 'Poulet Chic — Commande ' . $reference_commande,
                    'callback_url'  => BASE_URL . '/api/paiement/moov/callback',
                ]),
            ]);
            $reponse = curl_exec($ch);
            $code    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($code >= 200 && $code < 300) {
                $data = json_decode($reponse, true);
                return [
                    'succes'      => true,
                    'reference'   => $data['transaction_id'] ?? $ref,
                    'message'     => 'Requête de paiement Moov Money envoyée.',
                    'type'        => 'push',
                ];
            }

            error_log('[Paiement Moov] HTTP ' . $code . ' : ' . $reponse);
            return ['succes' => false, 'message' => 'Erreur API Moov Money (code ' . $code . ').'];

        } catch (Exception $e) {
            error_log('[Paiement Moov] Exception : ' . $e->getMessage());
            return ['succes' => false, 'message' => 'Erreur technique Moov Money.'];
        }
    }

    /**
     * KkiaPay — le paiement est géré par le widget frontend.
     * On retourne juste un succès ; l'UPDATE se fait via le callback.
     */
    private function paiementKkiaPay(string $reference_commande): array
    {
        return [
            'succes'      => true,
            'reference'   => $reference_commande,
            'message'     => 'Paiement via KkiaPay initié.',
            'type'        => 'widget',
        ];
    }

    /**
     * Paiement en espèces (pas d'API, validation immédiate)
     */
    private function paiementEspeces(string $reference_commande): array
    {
        return [
            'succes'      => true,
            'reference'   => $reference_commande,
            'message'     => 'Paiement à la livraison.',
            'type'        => 'cash',
        ];
    }

    /**
     * Vérifie le statut d'une transaction MTN MoMo
     */
    public function verifierStatutMTN(string $uuid): array
    {
        $cfg = $this->config['mtn_momo'];
        if (empty($cfg['subscription_key'])) {
            return ['statut' => 'reussi', 'message' => 'Mode démo — transaction simulée.'];
        }
        try {
            $token = $this->obtenirTokenMTN($cfg);
            if (!$token) return ['statut' => 'inconnu', 'message' => 'Auth échouée.'];

            $ch = curl_init($cfg['collection_url'] . '/' . $uuid);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => [
                    'Authorization: Bearer ' . $token,
                    'X-Target-Environment: ' . $cfg['environment'],
                    'Ocp-Apim-Subscription-Key: ' . $cfg['subscription_key'],
                ],
            ]);
            $reponse = curl_exec($ch);
            $code    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($code === 200) {
                $data = json_decode($reponse, true);
                return ['statut' => $data['status'] ?? 'inconnu', 'data' => $data];
            }
            return ['statut' => 'erreur', 'code' => $code];
        } catch (Exception $e) {
            return ['statut' => 'erreur', 'message' => $e->getMessage()];
        }
    }

    // ── Méthodes privées ──────────────────────────────────────

    private function obtenirTokenMTN(array $cfg): ?string
    {
        $auth = base64_encode($cfg['api_user'] . ':' . $cfg['api_key']);
        $ch = curl_init($cfg['token_url']);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Basic ' . $auth,
                'Ocp-Apim-Subscription-Key: ' . $cfg['subscription_key'],
            ],
            CURLOPT_POSTFIELDS     => 'grant_type=client_credentials',
        ]);
        $reponse = curl_exec($ch);
        $code    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code === 200) {
            $data = json_decode($reponse, true);
            return $data['access_token'] ?? null;
        }
        error_log('[MTN Token] HTTP ' . $code . ' : ' . $reponse);
        return null;
    }

    private function obtenirTokenMoov(array $cfg): ?string
    {
        $ch = curl_init($cfg['token_url']);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => json_encode([
                'api_key'    => $cfg['api_key'],
                'api_secret' => $cfg['api_secret'],
            ]),
        ]);
        $reponse = curl_exec($ch);
        $code    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code === 200) {
            $data = json_decode($reponse, true);
            return $data['token'] ?? $data['access_token'] ?? null;
        }
        return null;
    }

    private function genererUUID(): string
    {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            random_int(0, 0xffff), random_int(0, 0xffff),
            random_int(0, 0xffff), random_int(0, 0xffff),
            random_int(0, 0xffff), random_int(0, 0xffff),
            random_int(0, 0xffff), random_int(0, 0xffff)
        );
    }
}
