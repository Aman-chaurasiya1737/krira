<?php
/**
 * Krira - Navigation Bar Include
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/auth.php';

$currentCategory = $_GET['category'] ?? 'All';
$auth = new AuthService();
$currentUser = $auth->getCurrentUser();
?>

<!-- Announcement Strip -->
<div class="bg-maroon-900 text-ivory-100 text-xs py-2 px-4 text-center font-medium tracking-wide flex items-center justify-center space-x-2 border-b border-gold-500/30">
    <span class="text-gold-400"><i class="fa-solid fa-sparkles"></i></span>
    <span><strong>FESTIVE UTSAV SALE:</strong> Use coupon code <strong class="bg-gold-500 text-maroon-950 px-2 py-0.5 rounded text-[11px] font-bold">UTSAV20</strong> for 20% OFF | Free Cash on Delivery Across India</span>
</div>

<!-- Main Header -->
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-ivory-200 shadow-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            <!-- Mobile Menu Toggle -->
            <button id="mobile-menu-btn" class="md:hidden text-gray-700 hover:text-maroon-800 p-2 focus:outline-none" onclick="document.getElementById('mobile-nav').classList.toggle('hidden')">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>

            <!-- Brand Logo: KRIRA -->
            <a href="index.php" class="flex items-center space-x-3 group">
                <div class="w-11 h-11 rounded-full bg-gradient-to-br from-[#800020] to-[#4a0013] flex items-center justify-center shadow-md text-gold-400 group-hover:scale-105 transition-transform duration-300">
                    <i class="fa-solid fa-gem text-lg"></i>
                </div>
                <div class="flex flex-col">
                    <span class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-maroon-900 group-hover:text-maroon-700 transition-colors">
                        KRIRA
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
                        placeholder="Search flared gowns, silk tunics, palazzo suits..." 
                        class="w-full pl-10 pr-4 py-2 text-sm bg-ivory-100/80 border border-ivory-300 rounded-full focus:outline-none focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all placeholder:text-gray-400"
                    >
                    <span class="absolute left-3.5 top-2.5 text-gray-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                </form>
            </div>

            <!-- Right Action Icons: Auth & Cart -->
            <div class="flex items-center space-x-3 sm:space-x-5">
                
                <!-- Authentication Status -->
                <?php if ($currentUser): ?>
                    <div class="relative group">
                        <button class="flex items-center space-x-2 text-xs font-semibold text-maroon-900 bg-ivory-100/80 px-3 py-1.5 rounded-full border border-ivory-300 hover:bg-ivory-200 transition-colors">
                            <span class="w-6 h-6 rounded-full bg-maroon-800 text-gold-400 flex items-center justify-center text-[11px] font-bold">
                                <?= strtoupper(substr($currentUser['name'] ?: $currentUser['email'], 0, 1)) ?>
                            </span>
                            <span class="hidden sm:inline max-w-[100px] truncate">
                                <?= htmlspecialchars(explode(' ', $currentUser['name'])[0] ?: 'Account') ?>
                            </span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-gray-400"></i>
                        </button>
                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 mt-1 w-44 bg-white rounded-2xl shadow-xl border border-ivory-200 py-2 hidden group-hover:block z-50">
                            <div class="px-4 py-2 border-b border-gray-100 text-[11px]">
                                <div class="font-bold text-gray-900 truncate"><?= htmlspecialchars($currentUser['name']) ?></div>
                                <div class="text-gray-400 truncate"><?= htmlspecialchars($currentUser['email']) ?></div>
                            </div>
                            <a href="checkout.php" class="block px-4 py-2 text-xs text-gray-700 hover:bg-ivory-50">Saved Cart</a>
                            <a href="test-firebase.php" class="block px-4 py-2 text-xs text-gray-700 hover:bg-ivory-50">Database Status</a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <a href="logout.php" class="block px-4 py-2 text-xs text-red-600 font-semibold hover:bg-red-50">Log Out</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="hidden sm:flex items-center space-x-2 text-xs font-semibold">
                        <a href="login.php" class="text-maroon-900 hover:text-maroon-700 px-3 py-1.5 transition-colors">
                            Sign In
                        </a>
                        <a href="signup.php" class="bg-maroon-800 text-white hover:bg-maroon-900 px-3.5 py-1.5 rounded-full shadow-sm transition-colors">
                            Register
                        </a>
                    </div>
                <?php endif; ?>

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

        <!-- Desktop Category Menu Bar (All English Names) -->
        <nav class="hidden md:flex items-center justify-center space-x-8 py-3 border-t border-ivory-200 text-xs font-semibold uppercase tracking-wider text-gray-600">
            <a href="index.php" class="<?= empty($_GET['category']) || $_GET['category'] === 'All' ? 'text-maroon-800 font-bold border-b-2 border-maroon-800 pb-1' : 'hover:text-maroon-800 transition-colors' ?>">
                All Ensembles
            </a>
            <a href="index.php?category=<?= urlencode('Flared Gown Suits') ?>" class="<?= ($currentCategory === 'Flared Gown Suits') ? 'text-maroon-800 font-bold border-b-2 border-maroon-800 pb-1' : 'hover:text-maroon-800 transition-colors' ?>">
                Flared Gown Suits
            </a>
            <a href="index.php?category=<?= urlencode('Straight Tunic Sets') ?>" class="<?= ($currentCategory === 'Straight Tunic Sets') ? 'text-maroon-800 font-bold border-b-2 border-maroon-800 pb-1' : 'hover:text-maroon-800 transition-colors' ?>">
                Straight Tunic Sets
            </a>
            <a href="index.php?category=<?= urlencode('Wide-Leg Palazzo Sets') ?>" class="<?= ($currentCategory === 'Wide-Leg Palazzo Sets') ? 'text-maroon-800 font-bold border-b-2 border-maroon-800 pb-1' : 'hover:text-maroon-800 transition-colors' ?>">
                Wide-Leg Palazzo Sets
            </a>
            <a href="index.php?category=<?= urlencode('Handcrafted Cotton Sets') ?>" class="<?= ($currentCategory === 'Handcrafted Cotton Sets') ? 'text-maroon-800 font-bold border-b-2 border-maroon-800 pb-1' : 'hover:text-maroon-800 transition-colors' ?>">
                Handcrafted Cotton Sets
            </a>
            <a href="index.php?category=<?= urlencode('Luxury Evening Wear') ?>" class="<?= ($currentCategory === 'Luxury Evening Wear') ? 'text-maroon-800 font-bold border-b-2 border-maroon-800 pb-1' : 'hover:text-maroon-800 transition-colors' ?>">
                Luxury Evening Wear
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
                placeholder="Search Indian ethnic suits..." 
                class="w-full pl-10 pr-4 py-2 text-sm bg-ivory-100 border border-ivory-300 rounded-lg"
            >
            <span class="absolute left-3 top-2.5 text-gray-400">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </span>
        </form>

        <div class="grid grid-cols-2 gap-2 text-xs font-semibold">
            <a href="index.php" class="px-3 py-2 rounded-lg bg-ivory-100 text-maroon-900">All Ensembles</a>
            <a href="index.php?category=<?= urlencode('Flared Gown Suits') ?>" class="px-3 py-2 rounded-lg bg-ivory-100 text-maroon-900">Flared Gowns</a>
            <a href="index.php?category=<?= urlencode('Straight Tunic Sets') ?>" class="px-3 py-2 rounded-lg bg-ivory-100 text-maroon-900">Straight Tunics</a>
            <a href="index.php?category=<?= urlencode('Wide-Leg Palazzo Sets') ?>" class="px-3 py-2 rounded-lg bg-ivory-100 text-maroon-900">Palazzo Sets</a>
            <a href="index.php?category=<?= urlencode('Handcrafted Cotton Sets') ?>" class="px-3 py-2 rounded-lg bg-ivory-100 text-maroon-900">Cotton Sets</a>
            <a href="index.php?category=<?= urlencode('Luxury Evening Wear') ?>" class="px-3 py-2 rounded-lg bg-ivory-100 text-maroon-900">Evening Wear</a>
        </div>

        <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
            <?php if ($currentUser): ?>
                <div class="flex items-center space-x-2">
                    <span class="font-bold text-gray-800">Hi, <?= htmlspecialchars($currentUser['name'] ?: 'User') ?></span>
                    <a href="logout.php" class="text-red-600 font-bold underline ml-2">Log Out</a>
                </div>
            <?php else: ?>
                <div class="flex items-center space-x-3 w-full">
                    <a href="login.php" class="flex-1 text-center py-2 rounded-lg border border-maroon-800 text-maroon-800 font-bold">Sign In</a>
                    <a href="signup.php" class="flex-1 text-center py-2 rounded-lg bg-maroon-800 text-white font-bold">Register</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>
