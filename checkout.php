<?php
/**
 * Instant Checkout Page
 */
$pageTitle = 'Instant Checkout | Suhaan Ethnic Studio';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/cart.php';
require_once __DIR__ . '/includes/firestore.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$cart = new Cart();
$items = $cart->getItems();

// If cart is empty, redirect to cart page
if (empty($items)) {
    header('Location: cart.php');
    exit;
}

$subtotal = $cart->getSubtotal();
$discount = $cart->getDiscount();
$shipping = $cart->getShippingFee();
$total = $cart->getTotal();
$activeCoupon = $cart->getCoupon();

$firestore = new FirestoreService();
$storageMode = $firestore->getStorageMode();
?>

<!-- Checkout Breadcrumb / Steps -->
<div class="bg-ivory-100/50 border-b border-ivory-200 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="font-serif text-2xl font-bold text-maroon-900">Secure Instant Checkout</h1>
                <p class="text-xs text-gray-500 mt-0.5">Enter your shipping details below to complete your order</p>
            </div>
            <div class="flex items-center space-x-2 text-xs font-semibold text-gray-400">
                <span class="text-emerald-700"><i class="fa-solid fa-circle-check"></i> Bag</span>
                <span>→</span>
                <span class="text-maroon-900 underline font-bold">Checkout</span>
                <span>→</span>
                <span>Confirmation</span>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <?php if (!empty($_SESSION['checkout_error'])): ?>
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-circle-exclamation text-base"></i>
                <span><?= htmlspecialchars($_SESSION['checkout_error']) ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-800">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <?php unset($_SESSION['checkout_error']); ?>
    <?php endif; ?>

    <!-- Checkout Form Grid -->
    <form action="actions/process-order.php" method="POST" id="checkout-form">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <!-- Left: Delivery Address & Details (7 cols) -->
            <div class="lg:col-span-7 space-y-8">
                
                <!-- Shipping Address Card -->
                <div class="bg-white rounded-2xl border border-ivory-200 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex items-center justify-between border-b border-ivory-200 pb-4">
                        <div class="flex items-center space-x-3">
                            <span class="w-8 h-8 rounded-full bg-maroon-100 text-maroon-800 flex items-center justify-center font-bold text-xs">1</span>
                            <h2 class="font-serif text-lg font-bold text-gray-900">Delivery Address (India)</h2>
                        </div>
                        <span class="text-[11px] text-gray-400 font-medium">* Required fields</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <!-- Full Name -->
                        <div class="sm:col-span-2">
                            <label class="block font-bold text-gray-700 mb-1">Full Name *</label>
                            <input 
                                type="text" 
                                name="full_name" 
                                placeholder="e.g. Priya Sharma" 
                                class="w-full px-4 py-3 bg-ivory-50/50 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                                required
                            >
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">10-Digit Mobile Number *</label>
                            <div class="relative">
                                <span class="absolute left-3 top-3 text-gray-400 font-medium">+91</span>
                                <input 
                                    type="tel" 
                                    name="phone" 
                                    pattern="[0-9]{10}" 
                                    placeholder="9876543210" 
                                    class="w-full pl-12 pr-4 py-3 bg-ivory-50/50 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Email Address -->
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Email Address (for Receipt)</label>
                            <input 
                                type="email" 
                                name="email" 
                                placeholder="priya@example.com" 
                                class="w-full px-4 py-3 bg-ivory-50/50 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                            >
                        </div>

                        <!-- Street Address / House No -->
                        <div class="sm:col-span-2">
                            <label class="block font-bold text-gray-700 mb-1">Flat / House No. / Street / Landmark *</label>
                            <textarea 
                                name="address" 
                                rows="2" 
                                placeholder="House / Flat No., Apartment Name, Street Area, Landmark" 
                                class="w-full px-4 py-3 bg-ivory-50/50 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800 resize-none"
                                required
                            ></textarea>
                        </div>

                        <!-- City -->
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">City / Town *</label>
                            <input 
                                type="text" 
                                name="city" 
                                placeholder="e.g. New Delhi" 
                                class="w-full px-4 py-3 bg-ivory-50/50 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                                required
                            >
                        </div>

                        <!-- State -->
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">State *</label>
                            <select 
                                name="state" 
                                class="w-full px-4 py-3 bg-ivory-50/50 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                                required
                            >
                                <option value="Delhi" selected>Delhi</option>
                                <option value="Maharashtra">Maharashtra</option>
                                <option value="Punjab">Punjab</option>
                                <option value="Uttar Pradesh">Uttar Pradesh</option>
                                <option value="Haryana">Haryana</option>
                                <option value="Rajasthan">Rajasthan</option>
                                <option value="Gujarat">Gujarat</option>
                                <option value="Karnataka">Karnataka</option>
                                <option value="West Bengal">West Bengal</option>
                                <option value="Telangana">Telangana</option>
                                <option value="Madhya Pradesh">Madhya Pradesh</option>
                                <option value="Other">Other Indian State</option>
                            </select>
                        </div>

                        <!-- PIN Code -->
                        <div class="sm:col-span-2">
                            <label class="block font-bold text-gray-700 mb-1">PIN Code (6 digits) *</label>
                            <input 
                                type="text" 
                                name="pincode" 
                                pattern="[0-9]{6}" 
                                placeholder="e.g. 110006" 
                                class="w-full sm:w-1/2 px-4 py-3 bg-ivory-50/50 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                                required
                            >
                        </div>

                        <!-- Optional Notes -->
                        <div class="sm:col-span-2">
                            <label class="block font-bold text-gray-700 mb-1">Special Alteration / Delivery Instructions (Optional)</label>
                            <input 
                                type="text" 
                                name="notes" 
                                placeholder="e.g. Leave with security, extra 1-inch sleeve margin needed..." 
                                class="w-full px-4 py-3 bg-ivory-50/50 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                            >
                        </div>
                    </div>
                </div>

                <!-- Payment Selection Card (Auto-Purchase & Future Payment Gateway Placeholder) -->
                <div class="bg-white rounded-2xl border border-ivory-200 p-6 sm:p-8 shadow-sm space-y-4">
                    <div class="flex items-center space-x-3 border-b border-ivory-200 pb-4">
                        <span class="w-8 h-8 rounded-full bg-maroon-100 text-maroon-800 flex items-center justify-center font-bold text-xs">2</span>
                        <div>
                            <h2 class="font-serif text-lg font-bold text-gray-900">Payment & Purchase Confirmation</h2>
                            <p class="text-[11px] text-gray-500">Order will be placed instantly and recorded in Google Cloud Firestore</p>
                        </div>
                    </div>

                    <!-- Payment Mode Options -->
                    <div class="space-y-3 pt-2">
                        <!-- Option 1: Instant Auto Purchase / COD -->
                        <label class="flex items-start p-4 rounded-xl border-2 border-maroon-800 bg-maroon-50/30 cursor-pointer">
                            <input type="radio" name="payment_method" value="instant_purchase" checked class="mt-1 text-maroon-800 focus:ring-maroon-800">
                            <div class="ml-3">
                                <span class="font-bold text-xs text-gray-900 block">Instant Purchase & Cash on Delivery (Pre-selected)</span>
                                <span class="text-[11px] text-gray-500 leading-relaxed block mt-0.5">
                                    No immediate card payment needed. Order details will be saved to Firestore and marked as placed automatically.
                                </span>
                            </div>
                        </label>

                        <!-- Option 2: Future Payment Gateway Placeholder -->
                        <label class="flex items-start p-4 rounded-xl border border-ivory-300 bg-white hover:border-gray-400 cursor-pointer transition-colors">
                            <input type="radio" name="payment_method" value="online_gateway_placeholder" class="mt-1 text-maroon-800 focus:ring-maroon-800">
                            <div class="ml-3">
                                <div class="flex items-center space-x-2">
                                    <span class="font-bold text-xs text-gray-900">Online Payment Gateway (UPI / Cards / NetBanking)</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Gateway Hook Ready</span>
                                </div>
                                <span class="text-[11px] text-gray-500 leading-relaxed block mt-0.5">
                                    A placeholder hook is pre-coded in <code>actions/process-order.php</code>. You can easily plug in Razorpay, Stripe, or PhonePe credentials here later.
                                </span>
                            </div>
                        </label>
                    </div>

                    <!-- Developer Database Pill -->
                    <div class="mt-4 p-3 rounded-xl bg-ivory-100 border border-ivory-200 text-[11px] text-gray-600 flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-database text-gold-600"></i>
                            <span>Target Database: <strong><?= $storageMode === 'firestore' ? 'Google Cloud Firestore (Live)' : 'Local Mock File (data/orders.json)' ?></strong></span>
                        </div>
                        <a href="test-firebase.php" class="text-maroon-800 underline font-semibold">Config Info</a>
                    </div>
                </div>

            </div>

            <!-- Right: Order Summary Sticky Card (5 cols) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl border border-ivory-200 p-6 shadow-md sticky top-24 space-y-5">
                    
                    <h3 class="font-serif text-lg font-bold text-gray-900 border-b border-ivory-200 pb-3">
                        Order Items Summary (<?= $cart->getTotalCount() ?>)
                    </h3>

                    <!-- Mini Cart Items List -->
                    <div class="max-h-60 overflow-y-auto divide-y divide-ivory-100 pr-1">
                        <?php foreach ($items as $item): ?>
                            <div class="py-3 flex items-center space-x-3">
                                <div class="w-12 h-14 rounded-lg overflow-hidden bg-ivory-100 flex-shrink-0 border border-ivory-200">
                                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-full h-full object-cover object-top">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-xs text-gray-900 truncate"><?= htmlspecialchars($item['name']) ?></h4>
                                    <div class="text-[11px] text-gray-500">
                                        Size: <strong class="text-gray-700"><?= htmlspecialchars($item['size']) ?></strong> | Qty: <?= $item['quantity'] ?>
                                    </div>
                                </div>
                                <div class="text-right text-xs font-bold text-maroon-900">
                                    ₹<?= number_format($item['price'] * $item['quantity']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Financial Breakdown -->
                    <div class="space-y-2.5 pt-3 border-t border-ivory-200 text-xs">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span class="font-bold text-gray-900">₹<?= number_format($subtotal) ?></span>
                        </div>

                        <?php if ($discount > 0): ?>
                            <div class="flex justify-between text-emerald-700 font-medium">
                                <span>Discount (<?= htmlspecialchars($activeCoupon['code']) ?>)</span>
                                <span>-₹<?= number_format($discount) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="flex justify-between text-gray-600">
                            <span>Shipping</span>
                            <span>
                                <?php if ($shipping === 0.0): ?>
                                    <span class="text-emerald-700 font-bold uppercase text-[10px]">Free Delivery</span>
                                <?php else: ?>
                                    <span class="font-bold text-gray-900">₹<?= number_format($shipping) ?></span>
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="flex justify-between text-gray-600">
                            <span>GST / All Taxes</span>
                            <span class="text-gray-400">Included</span>
                        </div>
                    </div>

                    <!-- Total Amount Payable -->
                    <div class="pt-3 border-t border-ivory-200 flex items-baseline justify-between">
                        <div>
                            <span class="font-serif text-base font-bold text-gray-900 block">Total Amount</span>
                            <span class="text-[10px] text-gray-400">Net payable for order</span>
                        </div>
                        <span class="font-serif text-3xl font-extrabold text-maroon-900">
                            ₹<?= number_format($total) ?>
                        </span>
                    </div>

                    <!-- Auto Purchase / Submit Button -->
                    <button 
                        type="submit" 
                        id="submit-order-btn"
                        class="w-full py-4 px-6 rounded-xl bg-maroon-gradient hover:opacity-95 text-white font-bold text-sm tracking-wide shadow-xl shadow-maroon-900/30 transition-all flex items-center justify-center space-x-2"
                    >
                        <i class="fa-solid fa-lock text-gold-400 text-xs"></i>
                        <span>Complete Purchase (₹<?= number_format($total) ?>)</span>
                    </button>

                    <p class="text-[10px] text-center text-gray-400 leading-relaxed">
                        By clicking "Complete Purchase", your order will be automatically placed, registered in the database, and you will receive a receipt.
                    </p>

                </div>
            </div>

        </div>
    </form>

</div>

<script>
document.getElementById('checkout-form').addEventListener('submit', function() {
    const btn = document.getElementById('submit-order-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Saving Order to Database...';
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

