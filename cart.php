<?php
/**
 * Krira - Shopping Bag / Cart Page
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/cart.php';
$pageTitle = 'Shopping Bag | ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$cart = new Cart();
$items = $cart->getItems();
$subtotal = $cart->getSubtotal();
$discount = $cart->getDiscount();
$shipping = $cart->getShippingFee();
$total = $cart->getTotal();
$activeCoupon = $cart->getCoupon();
?>

<div class="bg-ivory-100/50 border-b border-ivory-200 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-serif text-2xl sm:text-3xl font-bold text-maroon-900">Your Shopping Bag</h1>
        <p class="text-xs text-gray-500 mt-1">Review your selected Krira ethnic ensembles before proceeding to Cash on Delivery checkout</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <?php if (empty($items)): ?>
        <!-- Empty Cart State -->
        <div class="bg-white rounded-2xl border border-ivory-200 p-12 text-center max-w-lg mx-auto shadow-sm">
            <div class="w-20 h-20 rounded-full bg-ivory-100 text-maroon-800 flex items-center justify-center text-3xl mx-auto mb-4">
                <i class="fa-solid fa-bag-shopping text-gold-600"></i>
            </div>
            <h2 class="font-serif text-2xl font-bold text-gray-800 mb-2">Your Bag is Empty</h2>
            <p class="text-xs text-gray-500 leading-relaxed mb-6">
                You haven't added any ethnic ensembles to your bag yet. Explore our handcrafted festive collections and find your royal fit!
            </p>
            <a href="index.php" class="inline-flex items-center space-x-2 px-8 py-3.5 rounded-full bg-gradient-to-r from-[#800020] to-[#4a0013] text-white text-xs font-bold tracking-wide shadow-lg hover:scale-105 transition-all">
                <span>Explore Krira Outfits</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>
    <?php else: ?>
        <!-- Active Cart Layout (Two Columns) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <!-- Left: Items List (8 cols) -->
            <div class="lg:col-span-8 space-y-4">
                <div class="bg-white rounded-2xl border border-ivory-200 shadow-sm overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-ivory-200 flex items-center justify-between">
                        <span class="text-sm font-bold text-gray-800">
                            Bag Items (<?= $cart->getTotalCount() ?> <?= $cart->getTotalCount() === 1 ? 'Piece' : 'Pieces' ?>)
                        </span>
                        <a href="actions/cart-actions.php?action=clear" class="text-xs text-red-600 hover:underline">
                            Clear Bag
                        </a>
                    </div>

                    <div class="divide-y divide-ivory-200">
                        <?php foreach ($items as $key => $item): ?>
                            <div id="cart-row-<?= htmlspecialchars($key) ?>" class="p-4 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                
                                <!-- Thumbnail & Info -->
                                <div class="flex items-center space-x-4">
                                    <div class="w-20 h-24 rounded-xl overflow-hidden bg-ivory-100 border border-ivory-200 flex-shrink-0">
                                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-full h-full object-cover object-top">
                                    </div>
                                    <div class="space-y-1">
                                        <span class="text-[10px] font-bold text-gold-700 uppercase tracking-wider"><?= htmlspecialchars($item['category']) ?></span>
                                        <h3 class="font-serif font-bold text-sm text-gray-900 line-clamp-1">
                                            <a href="product.php?id=<?= $item['product_id'] ?>" class="hover:text-maroon-800">
                                                <?= htmlspecialchars($item['name']) ?>
                                            </a>
                                        </h3>
                                        <div class="flex items-center space-x-2 text-xs text-gray-500">
                                            <span>Size: <strong class="text-gray-800"><?= htmlspecialchars($item['size']) ?></strong></span>
                                            <span>•</span>
                                            <span>Fabric: <?= htmlspecialchars($item['fabric'] ?? 'Indian Silk/Georgette') ?></span>
                                        </div>
                                        <div class="font-bold text-sm text-maroon-900 sm:hidden">
                                            ₹<?= number_format($item['price'] * $item['quantity']) ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Quantity Controls & Remove -->
                                <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto space-x-6">
                                    <!-- Stepper -->
                                    <div class="flex items-center border border-gray-300 rounded-lg bg-ivory-50/50 p-1">
                                        <button 
                                            type="button" 
                                            class="cart-qty-btn w-7 h-7 rounded text-gray-600 hover:bg-white font-bold text-sm transition-colors"
                                            data-key="<?= htmlspecialchars($key) ?>"
                                            data-action="decrease"
                                        >-</button>
                                        <span id="qty-<?= htmlspecialchars($key) ?>" class="w-8 text-center text-xs font-bold text-gray-800">
                                            <?= $item['quantity'] ?>
                                        </span>
                                        <button 
                                            type="button" 
                                            class="cart-qty-btn w-7 h-7 rounded text-gray-600 hover:bg-white font-bold text-sm transition-colors"
                                            data-key="<?= htmlspecialchars($key) ?>"
                                            data-action="increase"
                                        >+</button>
                                    </div>

                                    <!-- Line Price (Desktop) -->
                                    <div class="hidden sm:block text-right min-w-[90px]">
                                        <div class="font-bold text-sm text-maroon-900">
                                            ₹<?= number_format($item['price'] * $item['quantity']) ?>
                                        </div>
                                        <div class="text-[11px] text-gray-400">
                                            (₹<?= number_format($item['price']) ?> / pc)
                                        </div>
                                    </div>

                                    <!-- Remove Button -->
                                    <a 
                                        href="actions/cart-actions.php?action=remove&cart_key=<?= urlencode($key) ?>" 
                                        class="text-gray-400 hover:text-red-600 p-2 text-xs" 
                                        title="Remove Item"
                                    >
                                        <i class="fa-regular fa-trash-can text-sm"></i>
                                    </a>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Continue Shopping Link -->
                <div class="pt-2">
                    <a href="index.php" class="inline-flex items-center space-x-2 text-xs font-bold text-maroon-800 hover:underline">
                        <i class="fa-solid fa-arrow-left text-[10px]"></i>
                        <span>Continue Shopping for More Ensembles</span>
                    </a>
                </div>
            </div>

            <!-- Right: Order Summary (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Summary Card -->
                <div class="bg-white rounded-2xl border border-ivory-200 p-6 shadow-sm space-y-4">
                    <h2 class="font-serif text-lg font-bold text-gray-900 border-b border-ivory-200 pb-3">
                        Order Summary
                    </h2>

                    <!-- Price Breakdown -->
                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between text-gray-600">
                            <span>Bag Subtotal</span>
                            <span id="cart-subtotal-val" class="font-bold text-gray-900">₹<?= number_format($subtotal) ?></span>
                        </div>

                        <?php if ($discount > 0): ?>
                            <div class="flex justify-between text-emerald-700 font-medium">
                                <span>Festive Coupon (<?= htmlspecialchars($activeCoupon['code']) ?>)</span>
                                <span>-₹<?= number_format($discount) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="flex justify-between text-gray-600">
                            <span>Delivery Across India</span>
                            <span>
                                <?php if ($shipping === 0.0): ?>
                                    <span class="text-emerald-700 font-bold uppercase text-[11px]">Free Shipping</span>
                                <?php else: ?>
                                    <span class="font-bold text-gray-900">₹<?= number_format($shipping) ?></span>
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="flex justify-between text-gray-600">
                            <span>Payment Mode</span>
                            <span class="text-emerald-700 font-bold uppercase text-[11px]">Cash on Delivery</span>
                        </div>
                    </div>

                    <!-- Coupon Code Input -->
                    <div class="border-t border-b border-ivory-200 py-3">
                        <?php if ($activeCoupon): ?>
                            <div class="flex items-center justify-between bg-emerald-50 text-emerald-800 px-3 py-2 rounded-lg text-xs">
                                <div class="flex items-center space-x-2">
                                    <i class="fa-solid fa-tag text-emerald-600"></i>
                                    <span>Applied: <strong><?= htmlspecialchars($activeCoupon['code']) ?></strong></span>
                                </div>
                                <a href="actions/cart-actions.php?action=remove_coupon" class="text-red-500 font-bold hover:underline">Remove</a>
                            </div>
                        <?php else: ?>
                            <form action="actions/cart-actions.php" method="POST" class="flex gap-2">
                                <input type="hidden" name="action" value="coupon">
                                <input 
                                    type="text" 
                                    name="coupon_code" 
                                    placeholder="Enter Code (e.g. UTSAV20)" 
                                    class="flex-1 text-xs px-3 py-2 bg-ivory-50 border border-ivory-300 rounded-lg uppercase tracking-wider font-semibold focus:outline-none focus:ring-1 focus:ring-maroon-800"
                                    required
                                >
                                <button type="submit" class="px-3 py-2 bg-maroon-800 hover:bg-maroon-900 text-white rounded-lg text-xs font-bold transition-colors">
                                    Apply
                                </button>
                            </form>
                            <span class="text-[10px] text-gold-700 block mt-1 font-medium">Use code <strong>UTSAV20</strong> for 20% off!</span>
                        <?php endif; ?>
                    </div>

                    <!-- Grand Total -->
                    <div class="flex justify-between items-baseline pt-1">
                        <div>
                            <span class="font-serif text-base font-bold text-gray-900 block">Total Payable (COD)</span>
                            <span class="text-[10px] text-gray-400">Pay at doorstep upon delivery</span>
                        </div>
                        <span id="cart-total-val" class="font-serif text-2xl font-extrabold text-maroon-900">
                            ₹<?= number_format($total) ?>
                        </span>
                    </div>

                    <!-- Checkout Button -->
                    <div class="pt-3">
                        <a 
                            href="checkout.php" 
                            class="w-full py-4 px-6 rounded-xl bg-gradient-to-r from-[#800020] to-[#4a0013] hover:opacity-95 text-white font-bold text-sm tracking-wide shadow-lg shadow-maroon-900/20 transition-all flex items-center justify-center space-x-2 text-center"
                        >
                            <span>Proceed to Cash on Delivery</span>
                            <i class="fa-solid fa-arrow-right text-xs text-gold-400"></i>
                        </a>
                    </div>
                </div>

                <!-- Trust Badges -->
                <div class="bg-ivory-100/60 rounded-xl p-4 border border-ivory-200 text-xs text-gray-600 space-y-2">
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-hand-holding-dollar text-gold-600"></i>
                        <span>Zero upfront payment: Pay in cash or UPI when delivered</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-envelope text-gold-600"></i>
                        <span>Order details instantly dispatched to store administration</span>
                    </div>
                </div>
            </div>

        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
