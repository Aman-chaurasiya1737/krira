<?php
/**
 * Krira - Email Automation Configuration
 */

// Load Resend API Key securely from environment or local key file
$resendApiKey = getenv('RESEND_API_KEY') 
    ?: ($_ENV['RESEND_API_KEY'] ?? '');

if (empty($resendApiKey) && file_exists(__DIR__ . '/resend_key.txt')) {
    $resendApiKey = trim(file_get_contents(__DIR__ . '/resend_key.txt'));
}

// Load Web3Forms Access Key securely from environment or local key file (Option C)
$web3formsKey = getenv('WEB3FORMS_ACCESS_KEY')
    ?: ($_ENV['WEB3FORMS_ACCESS_KEY'] ?? '');

if (empty($web3formsKey) && file_exists(__DIR__ . '/web3forms_key.txt')) {
    $web3formsKey = trim(file_get_contents(__DIR__ . '/web3forms_key.txt'));
}

return [
    // Owner / Administrator recipients who receive new order alerts
    'owner_emails' => [
        'singhchandini843@gmail.com',
        'freegeminiaman@gmail.com',
    ],

    // Primary owner email
    'admin_email' => 'singhchandini843@gmail.com',

    // Sender details
    'from_email'  => 'onboarding@resend.dev',
    'from_name'   => 'Krira Orders',

    // Active Web3Forms Access Key (Option C: Direct delivery to Chandini without domain verification)
    'web3forms_access_key' => $web3formsKey,

    // Active Resend API Key (Backup / secondary delivery driver)
    'resend_api_key' => $resendApiKey,

    // Primary driver
    'driver'      => !empty($web3formsKey) ? 'web3forms' : 'resend',

    // Log all dispatched emails to local file for review
    'log_file'    => __DIR__ . '/../data/mail_logs.json',
];
