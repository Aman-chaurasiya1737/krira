<?php
/**
 * Google Cloud Firestore / Firebase Configuration
 * 
 * Instructions:
 * 1. Go to Firebase Console (https://console.firebase.google.com/)
 * 2. Select or create your project.
 * 3. Go to "Project settings" -> "General" -> get your "Project ID" and "Web API Key".
 * 4. Enable "Cloud Firestore" in Test Mode or Production Mode with read/write rules.
 * 5. Paste your Project ID and API Key below!
 * 
 * NOTE: If credentials are left as placeholders, the application will automatically
 * operate in 'Mock/Local Fallback' mode and store placed orders in 'data/orders.json'.
 */

return [
    // Enter your Firebase Project ID here (e.g., 'suhaan-ethnic-store')
    'project_id' => 'YOUR_FIREBASE_PROJECT_ID',

    // Enter your Firebase Web API Key here (from Project Settings -> Web API Key)
    'api_key' => 'YOUR_FIREBASE_WEB_API_KEY',

    // Firestore Database name (usually '(default)')
    'database_id' => '(default)',

    // Firestore Collection Names
    'collections' => [
        'orders'   => 'orders',
        'products' => 'products',
        'users'    => 'users',
    ],

    // Local Fallback Storage file (used when Firebase credentials are not yet provided)
    'fallback_file' => __DIR__ . '/../data/orders.json',

    // Optional: If you prefer using a Service Account JSON file instead of API Key,
    // place your service account file in config/service-account.json and specify path here:
    'service_account_path' => null, // e.g., __DIR__ . '/service-account.json'
];

