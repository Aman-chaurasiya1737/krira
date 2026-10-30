<?php
/**
 * Common Footer Include
 */
?>
<footer class="bg-maroon-950 text-ivory-100 mt-auto border-t-2 border-gold-500/40">
    <!-- Value Propositions Banner -->
    <div class="border-b border-white/10 bg-maroon-900/60 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-full bg-gold-500/20 text-gold-400 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-truck-fast text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-sm text-ivory-50">Free Express Shipping</h4>
                    <p class="text-xs text-ivory-300/80 mt-1">Across all pin-codes in India</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-full bg-gold-500/20 text-gold-400 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-certificate text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-sm text-ivory-50">100% Authentic Fabric</h4>
                    <p class="text-xs text-ivory-300/80 mt-1">Pure Georgette, Silk & Chanderi</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-full bg-gold-500/20 text-gold-400 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-arrows-rotate text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-sm text-ivory-50">Easy 7-Day Exchange</h4>
                    <p class="text-xs text-ivory-300/80 mt-1">Hassle-free size exchange</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-full bg-gold-500/20 text-gold-400 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-shield-halved text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-sm text-ivory-50">Secure Checkout</h4>
                    <p class="text-xs text-ivory-300/80 mt-1">COD & Online Payments Ready</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Footer Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
            <!-- Brand Column -->
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gold-500 text-maroon-950 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-gem"></i>
                    </div>
                    <span class="font-serif text-2xl font-bold tracking-tight text-white">SUHAAN</span>
                </div>
                <p class="text-xs text-ivory-200/80 leading-relaxed">
                    Celebrating the royal heritage of Indian craftsmanship. From majestic Anarkali suits to contemporary Shararas and handcrafted Lucknowi Chikankari sets.
                </p>
                <div class="flex space-x-3 text-gold-400 pt-2">
                    <a href="#" class="w-8 h-8 rounded-full bg-white/5 hover:bg-gold-500 hover:text-maroon-950 flex items-center justify-center transition-all"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full bg-white/5 hover:bg-gold-500 hover:text-maroon-950 flex items-center justify-center transition-all"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full bg-white/5 hover:bg-gold-500 hover:text-maroon-950 flex items-center justify-center transition-all"><i class="fa-brands fa-pinterest-p"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full bg-white/5 hover:bg-gold-500 hover:text-maroon-950 flex items-center justify-center transition-all"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Categories -->
            <div>
                <h4 class="font-serif text-gold-400 font-bold text-sm uppercase tracking-wider mb-4">Ethnic Collections</h4>
                <ul class="space-y-2 text-xs text-ivory-200/80">
                    <li><a href="index.php?category=<?= urlencode('Anarkali Suits') ?>" class="hover:text-gold-300 transition-colors">Royal Anarkali Suits</a></li>
                    <li><a href="index.php?category=<?= urlencode('Salwar Kameez') ?>" class="hover:text-gold-300 transition-colors">Embroidered Salwar Kameez</a></li>
                    <li><a href="index.php?category=<?= urlencode('Sharara Sets') ?>" class="hover:text-gold-300 transition-colors">Festive Sharara & Gharara Sets</a></li>
                    <li><a href="index.php?category=<?= urlencode('Kurti Sets') ?>" class="hover:text-gold-300 transition-colors">Chikankari & Silk Kurti Sets</a></li>
                    <li><a href="index.php?category=<?= urlencode('Party Wear') ?>" class="hover:text-gold-300 transition-colors">Banarasi Brocade & Velvet Suits</a></li>
                </ul>
            </div>

            <!-- Customer Service -->
            <div>
                <h4 class="font-serif text-gold-400 font-bold text-sm uppercase tracking-wider mb-4">Customer Care</h4>
                <ul class="space-y-2 text-xs text-ivory-200/80">
                    <li><a href="#" class="hover:text-gold-300 transition-colors">Size & Fit Guide</a></li>
                    <li><a href="#" class="hover:text-gold-300 transition-colors">Track Your Order</a></li>
                    <li><a href="#" class="hover:text-gold-300 transition-colors">Shipping & Delivery Policy</a></li>
                    <li><a href="#" class="hover:text-gold-300 transition-colors">Returns & Exchange</a></li>
                    <li><a href="test-firebase.php" class="text-gold-400 hover:underline">Database & Firebase API Status</a></li>
                </ul>
            </div>

            <!-- Contact & Studio -->
            <div>
                <h4 class="font-serif text-gold-400 font-bold text-sm uppercase tracking-wider mb-4">Heritage Studio</h4>
                <div class="space-y-3 text-xs text-ivory-200/80">
                    <p class="flex items-start space-x-2">
                        <i class="fa-solid fa-location-dot text-gold-400 mt-0.5"></i>
                        <span><?= STORE_ADDRESS ?></span>
                    </p>
                    <p class="flex items-center space-x-2">
                        <i class="fa-solid fa-phone text-gold-400"></i>
                        <span><?= STORE_PHONE ?></span>
                    </p>
                    <p class="flex items-center space-x-2">
                        <i class="fa-solid fa-envelope text-gold-400"></i>
                        <span><?= STORE_EMAIL ?></span>
                    </p>
                    <div class="pt-2">
                        <span class="inline-block px-3 py-1 bg-white/10 rounded text-[11px] text-ivory-300">
                            Orders Open 24/7 Online
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="border-t border-white/10 py-5 bg-black/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-ivory-300/60 space-y-3 sm:space-y-0">
            <p>© <?= date('Y') ?> Suhaan Ethnic Studio. Crafted for Indian Ladies Ethnic Couture.</p>
            <div class="flex items-center space-x-4">
                <span>Payment Options:</span>
                <span class="bg-white/10 px-2 py-0.5 rounded text-[10px] text-gold-400 font-bold">UPI</span>
                <span class="bg-white/10 px-2 py-0.5 rounded text-[10px] text-white">Cards</span>
                <span class="bg-white/10 px-2 py-0.5 rounded text-[10px] text-white">NetBanking</span>
                <span class="bg-white/10 px-2 py-0.5 rounded text-[10px] text-emerald-400 font-bold">COD</span>
            </div>
        </div>
    </div>
</footer>

<!-- Toast Notifications Container -->
<div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col space-y-3 pointer-events-none"></div>

<!-- Custom Scripts -->
<script src="assets/js/main.js"></script>
</body>
</html>

