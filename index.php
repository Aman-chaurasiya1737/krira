<?php
/**
 * Krira - Homepage & Indian Ethnic Suits Catalog
 */

require_once __DIR__ . '/config/app.php';
$pageTitle = APP_NAME . ' | ' . APP_TAGLINE;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
require_once __DIR__ . '/includes/products_data.php';

$allProducts = getProductsCatalog();
$categories = getCategories();

// Filters & Search
$selectedCategory = $_GET['category'] ?? 'All';
$searchQuery = trim($_GET['search'] ?? '');
$sortBy = $_GET['sort'] ?? 'default';

// Filter by category and search term
$filteredProducts = array_filter($allProducts, function($p) use ($selectedCategory, $searchQuery) {
    $matchesCategory = ($selectedCategory === 'All' || $p['category'] === $selectedCategory);
    
    $matchesSearch = true;
    if (!empty($searchQuery)) {
        $q = strtolower($searchQuery);
        $matchesSearch = (strpos(strtolower($p['name']), $q) !== false) 
                      || (strpos(strtolower($p['fabric']), $q) !== false)
                      || (strpos(strtolower($p['work']), $q) !== false)
                      || (strpos(strtolower($p['description']), $q) !== false)
                      || (strpos(strtolower($p['category']), $q) !== false);
    }

    return $matchesCategory && $matchesSearch;
});

// Sort logic
if ($sortBy === 'price_asc') {
    usort($filteredProducts, fn($a, $b) => $a['price'] <=> $b['price']);
} elseif ($sortBy === 'price_desc') {
    usort($filteredProducts, fn($a, $b) => $b['price'] <=> $a['price']);
} elseif ($sortBy === 'rating') {
    usort($filteredProducts, fn($a, $b) => $b['rating'] <=> $a['rating']);
}
?>

<!-- Hero Banner Section -->
<section class="relative bg-maroon-950 text-white overflow-hidden py-16 md:py-24 border-b border-gold-500/30">
    <!-- Decorative background elements -->
    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#d4af37_1px,transparent_1px)] [background-size:16px_16px]"></div>
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-maroon-700/50 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-gold-600/30 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-gold-500/10 border border-gold-500/30 text-gold-400 text-xs tracking-wider uppercase font-semibold">
                    <span>👑 Heritage Craftsmanship</span>
                    <span>•</span>
                    <span>Festive 2026 Collection</span>
                </div>
                
                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight tracking-tight text-ivory-50">
                    Elegance Woven in <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-200 via-amber-400 to-yellow-500 italic">Royal Indian</span> Traditions
                </h1>
                
                <p class="text-ivory-200/90 text-base sm:text-lg max-w-2xl leading-relaxed">
                    Discover handcrafted flared evening gowns, pure Chanderi silk straight tunics, flowy festive palazzo ensembles, and luxurious woven brocade sets curated by Krira.
                </p>

                <div class="pt-4 flex flex-wrap gap-4 justify-center lg:justify-start">
                    <a href="#catalog" class="px-8 py-3.5 rounded-full bg-gradient-to-r from-amber-400 to-yellow-600 text-maroon-950 font-bold text-sm tracking-wide shadow-lg hover:scale-105 transition-all duration-300 flex items-center space-x-2">
                        <span>Explore Ensembles</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                    <a href="index.php?category=<?= urlencode('Flared Gown Suits') ?>" class="px-7 py-3.5 rounded-full border border-gold-500/50 text-gold-300 font-semibold text-sm hover:bg-gold-500/10 transition-all">
                        Flared Gown Specials
                    </a>
                </div>

                <div class="pt-6 grid grid-cols-3 gap-4 border-t border-white/10 max-w-lg mx-auto lg:mx-0 text-center">
                    <div>
                        <div class="font-serif text-2xl font-bold text-gold-400">12+</div>
                        <div class="text-[11px] text-ivory-300 uppercase tracking-wider">Designer Outfits</div>
                    </div>
                    <div>
                        <div class="font-serif text-2xl font-bold text-gold-400">4.9 ★</div>
                        <div class="text-[11px] text-ivory-300 uppercase tracking-wider">Customer Rating</div>
                    </div>
                    <div>
                        <div class="font-serif text-2xl font-bold text-emerald-400">COD</div>
                        <div class="text-[11px] text-ivory-300 uppercase tracking-wider">Cash on Delivery</div>
                    </div>
                </div>
            </div>

            <!-- Hero Visual Card Showcase -->
            <div class="lg:col-span-5 relative">
                <div class="relative mx-auto max-w-sm">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl border-2 border-gold-500/40 bg-maroon-900 group">
                        <img 
                            src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=80" 
                            alt="Royal Crimson Embroidered Flared Gown Suit" 
                            class="w-full h-[480px] object-cover object-top group-hover:scale-105 transition-transform duration-700"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-maroon-950 via-transparent to-transparent opacity-80"></div>
                        <div class="absolute bottom-6 left-6 right-6 text-white space-y-2">
                            <span class="inline-block px-2.5 py-0.5 rounded bg-gold-500 text-maroon-950 text-[10px] font-bold uppercase tracking-wider">
                                Featured Festive Look
                            </span>
                            <h3 class="font-serif text-xl font-bold">Royal Crimson Flared Gown</h3>
                            <p class="text-xs text-ivory-200">Micro Velvet • Gold Cord Handwork • Sheer Scarf</p>
                            <div class="flex items-center justify-between pt-2">
                                <span class="font-serif text-lg font-bold text-gold-400">₹3,999 <span class="line-through text-xs text-gray-400">₹7,999</span></span>
                                <a href="product.php?id=1" class="text-xs font-semibold underline text-gold-300 hover:text-white">View Details →</a>
                            </div>
                        </div>
                    </div>

                    <!-- Decorative floating pill badge -->
                    <div class="absolute -bottom-4 -left-6 bg-white text-gray-800 px-4 py-3 rounded-xl shadow-xl flex items-center space-x-3 border border-gold-200">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold">Free COD Shipping</div>
                            <div class="text-[11px] text-gray-500">Pay When Delivered</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Category Pills & Filter Bar -->
<section id="catalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between border-b border-ivory-200 pb-6 gap-4">
        <div>
            <span class="text-xs font-bold text-gold-600 uppercase tracking-widest mb-1 block">Authentic Ethnic Wear</span>
            <h2 class="font-serif text-3xl font-bold text-maroon-900">
                <?= htmlspecialchars($categories[$selectedCategory] ?? 'Handcrafted Ladies Ensembles') ?>
            </h2>
            <?php if (!empty($searchQuery)): ?>
                <p class="text-sm text-gray-600 mt-1">
                    Showing results for "<strong><?= htmlspecialchars($searchQuery) ?></strong>" 
                    <a href="index.php" class="text-maroon-800 underline ml-2 text-xs font-semibold">Clear Search</a>
                </p>
            <?php endif; ?>
        </div>

        <!-- Sorting selector -->
        <div class="flex items-center space-x-3 text-sm">
            <span class="text-gray-500 text-xs">Sort by:</span>
            <select 
                class="bg-white border border-ivory-300 text-gray-700 text-xs font-medium rounded-lg px-3 py-2 focus:ring-maroon-800 focus:border-maroon-800"
                onchange="window.location.href = this.value"
            >
                <option value="index.php?category=<?= urlencode($selectedCategory) ?>&search=<?= urlencode($searchQuery) ?>&sort=default" <?= $sortBy === 'default' ? 'selected' : '' ?>>Featured</option>
                <option value="index.php?category=<?= urlencode($selectedCategory) ?>&search=<?= urlencode($searchQuery) ?>&sort=price_asc" <?= $sortBy === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                <option value="index.php?category=<?= urlencode($selectedCategory) ?>&search=<?= urlencode($searchQuery) ?>&sort=price_desc" <?= $sortBy === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                <option value="index.php?category=<?= urlencode($selectedCategory) ?>&search=<?= urlencode($searchQuery) ?>&sort=rating" <?= $sortBy === 'rating' ? 'selected' : '' ?>>Top Rated</option>
            </select>
        </div>
    </div>

    <!-- Category filter pills (All English) -->
    <div class="flex items-center space-x-2 overflow-x-auto py-4 scrollbar-none">
        <?php foreach ($categories as $catKey => $catLabel): ?>
            <a 
                href="index.php?category=<?= urlencode($catKey) ?>" 
                class="whitespace-nowrap px-4 py-2 rounded-full text-xs font-semibold tracking-wide transition-all <?= ($selectedCategory === $catKey) ? 'bg-maroon-800 text-white shadow-md' : 'bg-white text-gray-700 border border-ivory-300 hover:border-maroon-700' ?>"
            >
                <?= htmlspecialchars($catLabel) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Product Catalog Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <?php if (empty($filteredProducts)): ?>
        <div class="text-center py-16 bg-white rounded-2xl border border-ivory-200 p-8">
            <div class="w-16 h-16 mx-auto rounded-full bg-ivory-100 text-maroon-800 flex items-center justify-center text-2xl mb-4">
                <i class="fa-solid fa-vest-patches"></i>
            </div>
            <h3 class="font-serif text-xl font-bold text-gray-800">No ensembles found</h3>
            <p class="text-gray-500 text-sm mt-1">We couldn't find any designs matching your criteria.</p>
            <a href="index.php" class="inline-block mt-4 px-6 py-2 rounded-full bg-maroon-800 text-white text-xs font-semibold">View All Ensembles</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
            <?php foreach ($filteredProducts as $product): ?>
                <div class="product-card bg-white rounded-2xl overflow-hidden border border-ivory-200 flex flex-col justify-between group">
                    
                    <!-- Card Top / Image Area -->
                    <div class="relative">
                        <!-- Badge -->
                        <?php if (!empty($product['badge'])): ?>
                            <span class="absolute top-3 left-3 z-10 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider shadow-sm <?= ($product['badge'] === 'Bestseller' || $product['badge'] === 'Luxury Royal') ? 'bg-gold-500 text-maroon-950' : 'bg-maroon-800 text-white' ?>">
                                <?= htmlspecialchars($product['badge']) ?>
                            </span>
                        <?php endif; ?>

                        <!-- Quick Wishlist Button -->
                        <button class="absolute top-3 right-3 z-10 w-8 h-8 rounded-full bg-white/90 backdrop-blur-sm text-gray-400 hover:text-red-500 flex items-center justify-center shadow transition-colors">
                            <i class="fa-regular fa-heart text-xs"></i>
                        </button>

                        <!-- Product Image Link -->
                        <a href="product.php?id=<?= $product['id'] ?>" class="block img-zoom-container aspect-[3/4] bg-ivory-100">
                            <img 
                                src="<?= htmlspecialchars($product['image']) ?>" 
                                alt="<?= htmlspecialchars($product['name']) ?>" 
                                class="w-full h-full object-cover object-top"
                                loading="lazy"
                            >
                        </a>
                    </div>

                    <!-- Card Body -->
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <!-- Category & Fabric -->
                            <div class="flex items-center justify-between text-[11px] text-gray-500 font-medium mb-1">
                                <span class="text-gold-700 font-semibold uppercase tracking-wider"><?= htmlspecialchars($product['category']) ?></span>
                                <span><?= htmlspecialchars($product['fabric']) ?></span>
                            </div>

                            <!-- Title (English) -->
                            <h3 class="font-serif font-bold text-base text-gray-900 group-hover:text-maroon-800 transition-colors line-clamp-1 mb-2">
                                <a href="product.php?id=<?= $product['id'] ?>">
                                    <?= htmlspecialchars($product['name']) ?>
                                </a>
                            </h3>

                            <!-- Rating -->
                            <div class="flex items-center space-x-1.5 text-xs mb-3">
                                <div class="flex text-amber-400 text-[11px]">
                                    <i class="fa-solid fa-star"></i>
                                    <span class="ml-1 font-bold text-gray-800"><?= $product['rating'] ?></span>
                                </div>
                                <span class="text-gray-400 text-[11px]">(<?= $product['reviews_count'] ?> reviews)</span>
                            </div>
                        </div>

                        <!-- Price & Action Button -->
                        <div class="pt-3 border-t border-ivory-200">
                            <div class="flex items-baseline justify-between mb-3">
                                <div>
                                    <span class="font-serif text-lg font-bold text-maroon-900">
                                        ₹<?= number_format($product['price']) ?>
                                    </span>
                                    <span class="text-xs text-gray-400 line-through ml-1.5">
                                        ₹<?= number_format($product['original_price']) ?>
                                    </span>
                                </div>
                                <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">
                                    <?= $product['discount'] ?>% OFF
                                </span>
                            </div>

                            <!-- Buttons: Quick AJAX Add to Cart & View -->
                            <div class="grid grid-cols-2 gap-2">
                                <form action="actions/cart-actions.php" method="POST" class="ajax-add-to-cart">
                                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                    <input type="hidden" name="size" value="M">
                                    <input type="hidden" name="quantity" value="1">
                                    <button 
                                        type="submit" 
                                        class="w-full py-2 px-3 rounded-lg bg-maroon-800 hover:bg-maroon-900 text-white text-xs font-semibold tracking-wide transition-colors flex items-center justify-center space-x-1 shadow-sm"
                                    >
                                        <i class="fa-solid fa-bag-shopping text-[11px]"></i>
                                        <span>Add to Bag</span>
                                    </button>
                                </form>

                                <a 
                                    href="product.php?id=<?= $product['id'] ?>" 
                                    class="py-2 px-3 rounded-lg border border-maroon-800/30 text-maroon-800 hover:bg-maroon-50 text-xs font-semibold tracking-wide transition-colors text-center"
                                >
                                    Details
                                </a>
                            </div>
                        </div>

                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Festive Highlights Section -->
<section class="bg-ivory-100 border-t border-b border-ivory-200 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Tailored With Perfection</span>
            <h2 class="font-serif text-3xl font-bold text-maroon-900 mt-1">Why Discerning Women Choose Krira</h2>
            <p class="text-sm text-gray-600 mt-2">Every piece honors Indian artisanal craftsmanship, tailored for modern style and effortless comfort.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-2xl border border-ivory-200 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-maroon-50 text-maroon-800 flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-gem text-gold-600"></i>
                </div>
                <h3 class="font-serif font-bold text-lg text-gray-900 mb-2">Artisan Embroidery</h3>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Genuine hand-detailing and metallic embroidery crafted by skilled artisans from handloom clusters across India.
                </p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-ivory-200 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-maroon-50 text-maroon-800 flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-hand-holding-dollar text-gold-600"></i>
                </div>
                <h3 class="font-serif font-bold text-lg text-gray-900 mb-2">Zero-Risk Cash on Delivery</h3>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Order with total confidence. Pay in cash or UPI only after the package safely arrives at your doorstep.
                </p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-ivory-200 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-maroon-50 text-maroon-800 flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-cloud-bolt text-gold-600"></i>
                </div>
                <h3 class="font-serif font-bold text-lg text-gray-900 mb-2">Google Cloud Connected</h3>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Connected live with Google Cloud Firestore database for real-time order tracking and automated dispatch notifications.
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
