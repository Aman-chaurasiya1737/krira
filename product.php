<?php
/**
 * Krira - Product Details Page
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/products_data.php';

$productId = (int)($_GET['id'] ?? 1);
$product = getProductById($productId);

if (!$product) {
    header('Location: index.php');
    exit;
}

$pageTitle = $product['name'] . ' | ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$catalog = getProductsCatalog();
$relatedProducts = array_filter($catalog, function($p) use ($product) {
    return $p['id'] !== $product['id'] && ($p['category'] === $product['category'] || $p['fabric'] === $product['fabric']);
});
if (empty($relatedProducts)) {
    $relatedProducts = array_slice($catalog, 0, 4);
}
?>

<!-- Breadcrumbs -->
<div class="bg-ivory-100/60 border-b border-ivory-200 py-3">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-xs text-gray-500">
            <a href="index.php" class="hover:text-maroon-800 transition-colors">Home</a>
            <span>/</span>
            <a href="index.php?category=<?= urlencode($product['category']) ?>" class="hover:text-maroon-800 transition-colors">
                <?= htmlspecialchars($product['category']) ?>
            </a>
            <span>/</span>
            <span class="text-maroon-900 font-semibold truncate max-w-xs sm:max-w-md">
                <?= htmlspecialchars($product['name']) ?>
            </span>
        </nav>
    </div>
</div>

<!-- Main Product Details Section -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14">
        
        <!-- Left: Image Gallery (5 cols) -->
        <div class="lg:col-span-5 space-y-4">
            <!-- Main Photo Zoom Box -->
            <div class="relative bg-white rounded-2xl overflow-hidden border border-ivory-200 shadow-md aspect-[3/4]">
                <?php if (!empty($product['badge'])): ?>
                    <span class="absolute top-4 left-4 z-10 px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wider bg-maroon-800 text-white shadow">
                        <?= htmlspecialchars($product['badge']) ?>
                    </span>
                <?php endif; ?>

                <img 
                    id="main-product-img"
                    src="<?= htmlspecialchars($product['image']) ?>" 
                    alt="<?= htmlspecialchars($product['name']) ?>" 
                    class="w-full h-full object-cover object-top transition-transform duration-500"
                >
            </div>

            <!-- Thumbnails List -->
            <?php if (!empty($product['gallery'])): ?>
                <div class="flex items-center space-x-3 overflow-x-auto pb-2">
                    <?php foreach ($product['gallery'] as $index => $thumb): ?>
                        <button 
                            type="button" 
                            class="gallery-thumb flex-shrink-0 w-20 h-24 rounded-xl overflow-hidden border-2 transition-all <?= $index === 0 ? 'ring-2 ring-maroon-800 border-transparent' : 'border-ivory-300 opacity-70 hover:opacity-100' ?>"
                            data-full-src="<?= htmlspecialchars($thumb) ?>"
                        >
                            <img src="<?= htmlspecialchars($thumb) ?>" alt="Angle view" class="w-full h-full object-cover object-top">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right: Purchasing Controls & Descriptions (7 cols) -->
        <div class="lg:col-span-7 flex flex-col justify-between space-y-6">
            <div>
                <!-- Brand & Category -->
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-widest text-gold-700">
                        <?= htmlspecialchars($product['category']) ?>
                    </span>
                    <span class="text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full flex items-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                        Cash on Delivery Available
                    </span>
                </div>

                <!-- Product Name (English) -->
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-gray-900 mt-2 mb-3">
                    <?= htmlspecialchars($product['name']) ?>
                </h1>

                <!-- Rating -->
                <div class="flex items-center space-x-3 mb-6">
                    <div class="flex items-center bg-maroon-50 text-maroon-900 px-2.5 py-1 rounded-md text-xs font-bold">
                        <span><?= $product['rating'] ?></span>
                        <i class="fa-solid fa-star text-gold-500 text-[10px] ml-1"></i>
                    </div>
                    <span class="text-xs text-gray-500">Based on <?= $product['reviews_count'] ?> verified buyers</span>
                    <span class="text-gray-300">•</span>
                    <span class="text-xs text-emerald-600 font-semibold">SKU: KRI-<?= str_pad($product['id'], 4, '0', STR_PAD_LEFT) ?></span>
                </div>

                <!-- Price Box -->
                <div class="bg-ivory-100/70 p-4 rounded-xl border border-ivory-200 mb-6">
                    <div class="flex items-baseline space-x-3">
                        <span class="font-serif text-3xl font-extrabold text-maroon-900">
                            ₹<?= number_format($product['price']) ?>
                        </span>
                        <span class="text-sm text-gray-400 line-through">
                            ₹<?= number_format($product['original_price']) ?>
                        </span>
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-100/80 px-2 py-0.5 rounded">
                            <?= $product['discount'] ?>% OFF (Festive Special)
                        </span>
                    </div>
                    <p class="text-[11px] text-gray-500 mt-1">Inclusive of all taxes. Free Cash on Delivery shipping across India.</p>
                </div>

                <!-- Description (English) -->
                <p class="text-sm text-gray-700 leading-relaxed mb-6">
                    <?= htmlspecialchars($product['description']) ?>
                </p>

                <!-- Order Action Form -->
                <form action="actions/cart-actions.php" method="POST" id="main-product-form" class="space-y-6">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="size" id="selected-size-input" value="<?= $product['sizes'][0] ?? 'M' ?>">

                    <!-- Size Selector -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-bold text-gray-800 uppercase tracking-wider">
                                Select Size:
                            </label>
                            <button type="button" onclick="document.getElementById('size-guide-modal').classList.remove('hidden')" class="text-xs text-maroon-800 font-semibold hover:underline flex items-center">
                                <i class="fa-solid fa-ruler-horizontal mr-1 text-[11px]"></i> Size Chart Guide
                            </button>
                        </div>
                        <div class="flex flex-wrap gap-2.5">
                            <?php foreach ($product['sizes'] as $idx => $size): ?>
                                <button 
                                    type="button" 
                                    data-size="<?= htmlspecialchars($size) ?>"
                                    class="size-select-btn px-4 py-2.5 rounded-xl border text-xs font-bold transition-all <?= $idx === 0 ? 'bg-maroon-800 text-white border-maroon-800' : 'bg-white text-gray-700 border-gray-300 hover:border-maroon-800' ?>"
                                >
                                    <?= htmlspecialchars($size) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Quantity Stepper -->
                    <div>
                        <label class="text-xs font-bold text-gray-800 uppercase tracking-wider block mb-2">
                            Quantity:
                        </label>
                        <div class="inline-flex items-center border border-gray-300 rounded-xl bg-white p-1">
                            <button type="button" class="w-8 h-8 rounded-lg text-gray-600 hover:bg-ivory-100 font-bold" onclick="let q = document.getElementById('qty-input'); if(q.value > 1) q.value--;">-</button>
                            <input type="number" name="quantity" id="qty-input" value="1" min="1" max="10" class="w-12 text-center text-sm font-bold border-none focus:outline-none" readonly>
                            <button type="button" class="w-8 h-8 rounded-lg text-gray-600 hover:bg-ivory-100 font-bold" onclick="let q = document.getElementById('qty-input'); if(q.value < 10) q.value++;">+</button>
                        </div>
                    </div>

                    <!-- Dual CTAs: Add to Bag & Buy Now (COD) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <!-- Add to Bag (AJAX) -->
                        <button 
                            type="button" 
                            id="btn-add-to-cart"
                            class="w-full py-4 px-6 rounded-xl border-2 border-maroon-800 text-maroon-800 hover:bg-maroon-50 font-bold text-sm tracking-wide transition-all shadow-sm flex items-center justify-center space-x-2"
                            onclick="submitProductAddToCart(false)"
                        >
                            <i class="fa-solid fa-bag-shopping"></i>
                            <span>Add to Bag</span>
                        </button>

                        <!-- Buy Now (Direct to COD Checkout) -->
                        <button 
                            type="button" 
                            id="btn-buy-now"
                            class="w-full py-4 px-6 rounded-xl bg-gradient-to-r from-[#800020] to-[#4a0013] hover:opacity-95 text-white font-bold text-sm tracking-wide shadow-lg hover:shadow-maroon-900/30 transition-all flex items-center justify-center space-x-2"
                            onclick="submitProductAddToCart(true)"
                        >
                            <i class="fa-solid fa-bolt text-gold-400"></i>
                            <span>Buy Now (Cash on Delivery)</span>
                        </button>
                    </div>
                </form>

                <!-- Fabric & Craftsmanship Highlights Grid -->
                <div class="mt-8 border-t border-ivory-200 pt-6 space-y-4">
                    <h3 class="text-xs font-bold text-gray-900 uppercase tracking-wider">Garment Details & Specifications</h3>
                    
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="bg-white p-3 rounded-xl border border-ivory-200">
                            <span class="text-gray-400 block text-[10px] uppercase font-semibold">Fabric</span>
                            <span class="font-bold text-gray-800"><?= htmlspecialchars($product['fabric']) ?></span>
                        </div>
                        <div class="bg-white p-3 rounded-xl border border-ivory-200">
                            <span class="text-gray-400 block text-[10px] uppercase font-semibold">Embroidery / Work</span>
                            <span class="font-bold text-gray-800"><?= htmlspecialchars($product['work']) ?></span>
                        </div>
                        <div class="bg-white p-3 rounded-xl border border-ivory-200">
                            <span class="text-gray-400 block text-[10px] uppercase font-semibold">Color</span>
                            <span class="font-bold text-gray-800 flex items-center">
                                <span class="w-3 h-3 rounded-full mr-1.5 border border-gray-300" style="background-color: <?= $product['color_hex'] ?>;"></span>
                                <?= htmlspecialchars($product['color']) ?>
                            </span>
                        </div>
                        <div class="bg-white p-3 rounded-xl border border-ivory-200">
                            <span class="text-gray-400 block text-[10px] uppercase font-semibold">Care Instruction</span>
                            <span class="font-bold text-gray-800">Dry Clean Only</span>
                        </div>
                    </div>

                    <?php if (!empty($product['features'])): ?>
                        <div class="bg-white p-4 rounded-xl border border-ivory-200 text-xs text-gray-600 space-y-2">
                            <div class="font-bold text-gray-900 mb-1">Package Includes:</div>
                            <ul class="list-disc pl-4 space-y-1">
                                <?php foreach ($product['features'] as $f): ?>
                                    <li><?= htmlspecialchars($f) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- Related Ethnic Designs -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 border-t border-ivory-200">
    <div class="flex items-center justify-between mb-8">
        <div>
            <span class="text-xs font-bold text-gold-600 uppercase tracking-widest">More Suggestions</span>
            <h2 class="font-serif text-2xl font-bold text-maroon-900">Similar Festive Ensembles</h2>
        </div>
        <a href="index.php" class="text-xs font-bold text-maroon-800 hover:underline">View All Collections →</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach (array_slice($relatedProducts, 0, 4) as $rel): ?>
            <div class="product-card bg-white rounded-2xl overflow-hidden border border-ivory-200 p-3 flex flex-col justify-between">
                <a href="product.php?id=<?= $rel['id'] ?>" class="aspect-[3/4] block rounded-xl overflow-hidden bg-ivory-100 mb-3">
                    <img src="<?= htmlspecialchars($rel['image']) ?>" alt="<?= htmlspecialchars($rel['name']) ?>" class="w-full h-full object-cover object-top">
                </a>
                <div>
                    <span class="text-[10px] font-bold text-gold-700 uppercase"><?= htmlspecialchars($rel['category']) ?></span>
                    <h4 class="font-serif font-bold text-sm text-gray-900 truncate">
                        <a href="product.php?id=<?= $rel['id'] ?>"><?= htmlspecialchars($rel['name']) ?></a>
                    </h4>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="font-bold text-sm text-maroon-900">₹<?= number_format($rel['price']) ?></span>
                        <a href="product.php?id=<?= $rel['id'] ?>" class="text-[11px] text-maroon-800 underline font-semibold">View</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Size Chart Guide Modal -->
<div id="size-guide-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-ivory-200">
        <div class="flex items-center justify-between border-b pb-4 mb-4">
            <h3 class="font-serif text-lg font-bold text-maroon-900">Krira Standard Size Guide (Inches)</h3>
            <button type="button" onclick="document.getElementById('size-guide-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-800 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-ivory-100 text-maroon-900 font-bold border-b border-ivory-300">
                        <th class="p-2.5">Size</th>
                        <th class="p-2.5">Bust (in)</th>
                        <th class="p-2.5">Waist (in)</th>
                        <th class="p-2.5">Hip (in)</th>
                        <th class="p-2.5">Length (in)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr><td class="p-2.5 font-bold">XS</td><td class="p-2.5">34</td><td class="p-2.5">28</td><td class="p-2.5">38</td><td class="p-2.5">46</td></tr>
                    <tr class="bg-ivory-50/50"><td class="p-2.5 font-bold">S</td><td class="p-2.5">36</td><td class="p-2.5">30</td><td class="p-2.5">40</td><td class="p-2.5">46</td></tr>
                    <tr><td class="p-2.5 font-bold">M</td><td class="p-2.5">38</td><td class="p-2.5">32</td><td class="p-2.5">42</td><td class="p-2.5">48</td></tr>
                    <tr class="bg-ivory-50/50"><td class="p-2.5 font-bold">L</td><td class="p-2.5">40</td><td class="p-2.5">34</td><td class="p-2.5">44</td><td class="p-2.5">48</td></tr>
                    <tr><td class="p-2.5 font-bold">XL</td><td class="p-2.5">42</td><td class="p-2.5">36</td><td class="p-2.5">46</td><td class="p-2.5">50</td></tr>
                    <tr class="bg-ivory-50/50"><td class="p-2.5 font-bold">XXL</td><td class="p-2.5">44</td><td class="p-2.5">38</td><td class="p-2.5">48</td><td class="p-2.5">50</td></tr>
                </tbody>
            </table>
        </div>
        <p class="text-[11px] text-gray-500 mt-4 leading-relaxed">
            * All measurements are body measurements in inches. All Krira ensembles come with a 2-inch extra inner margin for easy alteration.
        </p>
    </div>
</div>

<script>
async function submitProductAddToCart(redirectToCheckout = false) {
    const form = document.getElementById('main-product-form');
    if (!form) return;

    if (redirectToCheckout) {
        let redirectInput = form.querySelector('input[name="redirect_to_checkout"]');
        if (!redirectInput) {
            redirectInput = document.createElement('input');
            redirectInput.type = 'hidden';
            redirectInput.name = 'redirect_to_checkout';
            form.appendChild(redirectInput);
        }
        redirectInput.value = '1';

        let actionInput = form.querySelector('input[name="action"]');
        if (!actionInput) {
            actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            form.appendChild(actionInput);
        }
        actionInput.value = 'add';

        form.action = 'actions/cart-actions.php';
        form.submit();
        return;
    }

    // Normal AJAX Add to Bag
    let existingRedirect = form.querySelector('input[name="redirect_to_checkout"]');
    if (existingRedirect) existingRedirect.remove();

    const formData = new FormData(form);
    formData.append('action', 'add');

    const btn = document.getElementById('btn-add-to-cart');
    const originalText = btn ? btn.innerHTML : '';
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Adding...';
    }

    try {
        const response = await fetch('actions/cart-actions.php', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await response.json();

        if (data.success) {
            showToast(data.message || 'Item added to your bag!');
            updateCartBadges(data.cart_count);
        } else {
            showToast(data.message || 'Error adding item.', 'error');
        }
    } catch (err) {
        console.error(err);
        form.submit();
    } finally {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
