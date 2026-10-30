<?php
/**
 * Common Header Include
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/firestore.php';

$cart = new Cart();
$cartCount = $cart->getTotalCount();
$pageTitle = $pageTitle ?? (APP_NAME . ' | ' . APP_TAGLINE);
$firestoreService = new FirestoreService();
$storageMode = $firestoreService->getStorageMode();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="Shop handcrafted Indian Ladies Suits - Anarkali, Salwar Kameez, Sharara Sets, Kurti Sets & Royal Festive Wear.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (via official CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maroon: {
                            50: '#fff1f2',
                            100: '#ffe4e6',
                            700: '#9f1239',
                            800: '#800020',
                            900: '#4c0519',
                            950: '#2b000b'
                        },
                        gold: {
                            100: '#fef3c7',
                            400: '#fbbf24',
                            500: '#d4af37',
                            600: '#b8860b',
                            700: '#92400e'
                        },
                        ivory: {
                            50: '#fdfbf7',
                            100: '#f9f5ec',
                            200: '#f2ebd9',
                            300: '#e5d7ba'
                        }
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        sans: ['Plus Jakarta Sans', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-ivory-50 text-gray-800 flex flex-col min-h-screen antialiased selection:bg-maroon-800 selection:text-white">

