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

    // Active Resend API Key
    'resend_api_key' => $resendApiKey,

    // Delivery Driver
    'driver'      => 'resend',

    // Log all dispatched emails to local file for review
    'log_file'    => __DIR__ . '/../data/mail_logs.json',
];
