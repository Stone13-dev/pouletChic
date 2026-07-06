<?php
// config/paiement.php
// Configuration des APIs de paiement mobile (Bénin)

return [
    // ── MTN MoMo ──────────────────────────────────────────────
    // API : Collection (Request to Pay) — sandbox / production
    'mtn_momo' => [
        // Identifiants fournis par MTN via le portail developer.mtn.com
        'subscription_key'     => getenv('MTN_SUBSCRIPTION_KEY') ?: '',
        'api_user'             => getenv('MTN_API_USER') ?: '',
        'api_key'              => getenv('MTN_API_KEY') ?: '',
        'environment'          => 'sandbox',              // 'sandbox' | 'production'
        'collection_url'       => 'https://sandbox.momodeveloper.mtn.com/collection/v1_0/requesttopay',
        'token_url'            => 'https://sandbox.momodeveloper.mtn.com/collection/token/',
        // Préfixe de référence pour idempotence
        'reference_prefix'     => 'PC-MTN-',
        // Numéro marchand MTN MoMo (en production)
        'merchant_number'      => '22997000000',
    ],

    // ── Moov Money ────────────────────────────────────────────
    // API : Moov Africa Bénin — via leur portail développeur
    'moov_money' => [
        'api_key'              => getenv('MOOV_API_KEY') ?: '',
        'api_secret'           => getenv('MOOV_API_SECRET') ?: '',
        'environment'          => 'sandbox',              // 'sandbox' | 'production'
        'payment_url'          => 'https://sandbox-api.moovafrica.benin/v1/payments',
        'token_url'            => 'https://sandbox-api.moovafrica.benin/v1/auth/token',
        'reference_prefix'     => 'PC-MV-',
        'merchant_number'      => '22997000001',
    ],

    // ── KkiaPay (MTN MoMo / Moov Money / Free Money) ────────
    // Widget front-end : <script src="https://cdn.kkiapay.me/k.js"></script>
    'kkiapay' => [
        'public_key'  => 'b03e7ab06f1f11f1bd594f967bfe0a38',
        'private_key' => 'tpk_b03ea1c16f1f11f1bd594f967bfe0a38',
        'secret'      => 'tsk_b03ea1c26f1f11f1bd594f967bfe0a38',
        'type'        => 'widget',
    ],

    // ── Espèces (pas d'API) ───────────────────────────────────
    'especes' => [
        'type' => 'cash_on_delivery',
    ],
];
