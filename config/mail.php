<?php
/**
 * Krira - Email Automation Configuration
 * 
 * Target: When an order is placed, customer details (Name, Phone, Email,
 * Address, Items, Total) are automatically sent to ADMIN_ORDER_EMAIL.
 */

return [
    // The recipient admin email specified by the store owner
    'admin_email' => 'singhchandini843@gmail.com',

    // Sender details
    'from_email'  => 'orders@krira.com',
    'from_name'   => 'Krira Ethnic Studio',

    // Delivery Driver: 'auto' | 'resend' | 'smtp' | 'mail'
    // 'auto' tries configured REST API or PHP mail() and always records to data/mail_logs.json
    'driver'      => 'auto',

    // OPTIONAL: Resend API Key (Recommended for 100% reliable inbox delivery on Vercel/cloud)
    // Get free key from https://resend.com (free 3,000 emails/month)
    'resend_api_key' => '', // e.g. 're_123456789...'

    // OPTIONAL: SMTP Settings (e.g., Gmail with App Password)
    'smtp' => [
        'host'       => 'smtp.gmail.com',
        'port'       => 587,
        'username'   => '', // your Gmail address
        'password'   => '', // your 16-character Google App Password
        'encryption' => 'tls',
    ],

    // Log all dispatched emails to local file for review & verification
    'log_file'    => __DIR__ . '/../data/mail_logs.json',
];
