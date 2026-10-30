<?php
/**
 * Navigation Bar Include
 */
$currentCategory = $_GET['category'] ?? 'All';
?>

<!-- Announcement Strip -->
<div class="bg-maroon-900 text-ivory-100 text-xs py-2 px-4 text-center font-medium tracking-wide flex items-center justify-center space-x-2 border-b border-gold-500/30">
    <span class="text-gold-400"><i class="fa-solid fa-sparkles"></i></span>
    <span><strong>FESTIVE UTSAV SALE:</strong> Use coupon code <strong class="bg-gold-500 text-maroon-950 px-2 py-0.5 rounded text-[11px] font-bold">UTSAV20</strong> for 20% OFF | Free Shipping Across India</span>
</div>

<!-- Main Header -->
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-ivory-200 shadow-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            <!-- Mobile Menu Toggle -->
            <button id="mobile-menu-btn" class="md:hidden text-gray-700 hover:text-maroon-800 p-2 focus:outline-none" onclick="document.getElementById('mobile-nav').classList.toggle('hidden')">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>

            <!-- Brand Logo -->
            <a href="index.php" class="flex items-center space-x-3 group">
                <div class="w-11 h-11 rounded-full bg-maroon-gradient flex items-center justify-center shadow-md text-gold-400 group-hover:scale-105 transition-transform duration-300">
                    <i class="fa-solid fa-gem text-lg"></i>
                </div>
                <div class="flex flex-col">
                    <span class="font-serif text-2xl font-bold tracking-tight text-maroon-900 group-hover:text-maroon-700 transition-colors">
                        SUHAAN
                    </span>
                    <span class="text-[10px] tracking-widest uppercase font-semibold text-gold-600 -mt-1">
                        Ethnic Couture
                    </span>
                </div>
            </a>

            <!-- Search Bar (Desktop) -->
            <div class="hidden lg:flex items-center flex-1 max-w-md mx-8">
                <form action="index.php" method="GET" class="w-full relative">
                    <input 
                        type="text" 
                        name="search" 
                        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                        placeholder="Search Anarkali, Sharara, Silk Salwar Suits..." 
                        class="w-full pl-10 pr-4 py-2 text-sm bg-ivory-100/80 border border-ivory-300 rounded-full focus:outline-none focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all placeholder:text-gray-400"
                    >
                    <span class="absolute left-3.5 top-2.5 text-gray-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                </form>
            </div>

            <!-- Right Action Icons & Database Status -->
            <div class="flex items-center space-x-4 sm:space-x-6">
                <!-- Database Pill / Indicator -->
                <a href="test-firebase.php" class="hidden sm:inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-medium border <?= $storageMode === 'firestore' ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-amber-50 text-amber-700 border-amber-300' ?>" title="Database Connection Status">
                    <span class="w-2 h-2 rounded-full <?= $storageMode === 'firestore' ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500' ?>"></span>
                    <span><?= $storageMode === 'firestore' ? 'Firestore Connected' : 'DB: Local Mock' ?></span>
                </a>

                <!-- Wishlist link (visual cue) -->
                <a href="index.php" class="hidden sm:flex text-gray-600 hover:text-maroon-800 transition-colors p-2" title="Wishlist">
                    <i class="fa-regular fa-heart text-lg"></i>
                </a>

                <!-- Shopping Bag / Cart -->
                <a href="cart.php" class="relative flex items-center space-x-2 text-maroon-900 hover:text-maroon-700 transition-colors group p-2">
                    <div class="relative">
                        <i class="fa-solid fa-bag-shopping text-2xl group-hover:scale-110 transition-transform"></i>
                        <span class="cart-count-badge absolute -top-1.5 -right-2 bg-maroon-800 text-gold-400 border-2 border-white text-[11px] font-bold w-5 h-5 rounded-full flex items-center justify-center <?= $cartCount > 0 ? '' : 'hidden' ?>">
                            <?= $cartCount ?>
                        </span>
                    </div>
                    <span class="hidden md:inline font-semibold text-sm">Bag</span>
                </a>
            </div>

        </div>

        <!-- Desktop Category Menu Bar -->
        <nav class="hidden md:flex items-center justify-center space-x-8 py-3 border-t border-ivory-200 text-xs font-semibold uppercase tracking-wider text-gray-600">
            <a href="index.php" class="<?= empty($_GET['category']) || $_GET['category'] === 'All' ? 'text-maroon-800 font-bold border-b-2 border-maroon-800 pb-1' : 'hover:text-maroon-800 transition-colors' ?>">
                All Suits
            </a>
            <a href="index.php?category=<?= urlencode('Anarkali Suits') ?>" class="<?= ($currentCategory === 'Anarkali Suits') ? 'text-maroon-800 font-bold border-b-2 border-maroon-800 pb-1' : 'hover:text-maroon-800 transition-colors' ?>">
                Anarkali Suits
            </a>
            <a href="index.php?category=<?= urlencode('Salwar Kameez') ?>" class="<?= ($currentCategory === 'Salwar Kameez') ? 'text-maroon-800 font-bold border-b-2 border-maroon-800 pb-1' : 'hover:text-maroon-800 transition-colors' ?>">
                Salwar Kameez
            </a>
            <a href="index.php?category=<?= urlencode('Sharara Sets') ?>" class="<?= ($currentCategory === 'Sharara Sets') ? 'text-maroon-800 font-bold border-b-2 border-maroon-800 pb-1' : 'hover:text-maroon-800 transition-colors' ?>">
                Sharara Sets
            </a>
            <a href="index.php?category=<?= urlencode('Kurti Sets') ?>" class="<?= ($currentCategory === 'Kurti Sets') ? 'text-maroon-800 font-bold border-b-2 border-maroon-800 pb-1' : 'hover:text-maroon-800 transition-colors' ?>">
                Kurti Sets
            </a>
            <a href="index.php?category=<?= urlencode('Party Wear') ?>" class="<?= ($currentCategory === 'Party Wear') ? 'text-maroon-800 font-bold border-b-2 border-maroon-800 pb-1' : 'hover:text-maroon-800 transition-colors' ?>">
                Party Wear
            </a>
        </nav>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-nav" class="hidden md:hidden bg-white border-t border-ivory-200 px-4 pt-3 pb-6 space-y-3">
        <form action="index.php" method="GET" class="relative mb-3">
            <input 
                type="text" 
                name="search" 
                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                placeholder="Search ladies suits..." 
                class="w-full pl-10 pr-4 py-2 text-sm bg-ivory-100 border border-ivory-300 rounded-lg"
            >
            <span class="absolute left-3 top-2.5 text-gray-400">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </span>
        </form>
        <div class="grid grid-cols-2 gap-2 text-sm font-medium">
            <a href="index.php" class="px-3 py-2 rounded-lg bg-ivory-100 text-maroon-900">All Collections</a>
            <a href="index.php?category=<?= urlencode('Anarkali Suits') ?>" class="px-3 py-2 rounded-lg bg-ivory-100 text-maroon-900">Anarkali Suits</a>
            <a href="index.php?category=<?= urlencode('Salwar Kameez') ?>" class="px-3 py-2 rounded-lg bg-ivory-100 text-maroon-900">Salwar Kameez</a>
            <a href="index.php?category=<?= urlencode('Sharara Sets') ?>" class="px-3 py-2 rounded-lg bg-ivory-100 text-maroon-900">Sharara Sets</a>
            <a href="index.php?category=<?= urlencode('Kurti Sets') ?>" class="px-3 py-2 rounded-lg bg-ivory-100 text-maroon-900">Kurti Sets</a>
            <a href="index.php?category=<?= urlencode('Party Wear') ?>" class="px-3 py-2 rounded-lg bg-ivory-100 text-maroon-900">Party Wear</a>
        </div>
        <div class="pt-2 border-t border-gray-100">
            <a href="test-firebase.php" class="text-xs text-gray-500 flex items-center space-x-2 py-1">
                <i class="fa-solid fa-database text-gold-600"></i>
                <span>Database Settings & Firebase API Status</span>
            </a>
        </div>
    </div>
</header>

