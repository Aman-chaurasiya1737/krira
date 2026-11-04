<?php
/**
 * Krira - Custom Instant Checkout Page (Cash on Delivery Only)
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/cart.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/firestore.php';

$cart = new Cart();
$items = $cart->getItems();

// If cart is empty, redirect to cart page
if (empty($items)) {
    header('Location: cart.php');
    exit;
}

$auth = new AuthService();
$currentUser = $auth->getCurrentUser();

$subtotal = $cart->getSubtotal();
$discount = $cart->getDiscount();
$shipping = $cart->getShippingFee();
$total = $cart->getTotal();
$activeCoupon = $cart->getCoupon();

$pageTitle = 'Custom Checkout | ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- Checkout Step Header -->
<div class="bg-ivory-100/60 border-b border-ivory-200 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h1 class="font-serif text-2xl font-bold text-maroon-900">Custom Delivery Checkout</h1>
                <p class="text-xs text-gray-500 mt-0.5">Please provide your delivery information to place your Cash on Delivery order</p>
            </div>
            <div class="flex items-center space-x-2 text-xs font-semibold text-gray-400">
                <span class="text-emerald-700"><i class="fa-solid fa-circle-check"></i> Bag</span>
                <span>→</span>
                <span class="text-maroon-900 underline font-bold">Delivery & COD</span>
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

    <!-- User Authentication Prompt if Guest -->
    <?php if (!$currentUser): ?>
        <div class="mb-8 p-4 rounded-2xl bg-amber-50/70 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center space-x-3 text-amber-900">
                <div class="w-8 h-8 rounded-full bg-amber-200 text-amber-900 flex items-center justify-center font-bold">
                    <i class="fa-regular fa-user"></i>
                </div>
                <div>
                    <strong>Checking out as a Guest?</strong>
                    <span class="text-gray-600 block sm:inline"> You can complete your order directly, or sign in to auto-fill your delivery info.</span>
                </div>
            </div>
            <div class="flex items-center space-x-2 flex-shrink-0">
                <a href="login.php?redirect=checkout.php" class="px-4 py-2 rounded-xl bg-maroon-800 text-white font-bold hover:bg-maroon-900 transition-colors">
                    Log In
                </a>
                <a href="signup.php?redirect=checkout.php" class="px-4 py-2 rounded-xl border border-maroon-800 text-maroon-800 font-bold hover:bg-white transition-colors">
                    Sign Up
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="mb-8 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between text-xs text-emerald-900">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                <span>Logged in as <strong><?= htmlspecialchars($currentUser['name'] ?: $currentUser['email']) ?></strong>. Your details have been auto-filled.</span>
            </div>
            <a href="logout.php" class="text-maroon-800 font-bold underline hover:text-maroon-950">Switch Account</a>
        </div>
    <?php endif; ?>

    <!-- Main Checkout Form Grid -->
    <form action="actions/process-order.php" method="POST" id="checkout-form">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <!-- Left: Delivery Address & Details (7 cols) -->
            <div class="lg:col-span-7 space-y-8">
                
                <!-- Section 1: Customer Details -->
                <div class="bg-white rounded-2xl border border-ivory-200 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex items-center justify-between border-b border-ivory-200 pb-4">
                        <div class="flex items-center space-x-3">
                            <span class="w-8 h-8 rounded-full bg-maroon-100 text-maroon-800 flex items-center justify-center font-bold text-xs">1</span>
                            <div>
                                <h2 class="font-serif text-lg font-bold text-gray-900">Customer Delivery Information</h2>
                                <p class="text-[11px] text-gray-500">All fields marked with * are required for courier delivery</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <!-- Full Name -->
                        <div class="sm:col-span-2">
                            <label class="block font-bold text-gray-700 mb-1">Full Name *</label>
                            <input 
                                type="text" 
                                name="full_name" 
                                value="<?= htmlspecialchars($currentUser['name'] ?? '') ?>"
                                placeholder="e.g. Priya Sharma" 
                                class="w-full px-4 py-3 bg-ivory-50/50 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                                required
                            >
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">10-Digit Mobile Number *</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-3 text-gray-400 font-medium">+91</span>
                                <input 
                                    type="tel" 
                                    name="phone" 
                                    pattern="[0-9]{10}" 
                                    value="<?= htmlspecialchars($currentUser['phone'] ?? '') ?>"
                                    placeholder="9876543210" 
                                    class="w-full pl-12 pr-4 py-3 bg-ivory-50/50 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Email Address -->
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Email Address</label>
                            <input 
                                type="email" 
                                name="email" 
                                value="<?= htmlspecialchars($currentUser['email'] ?? '') ?>"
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
                                <option value="Bihar">Bihar</option>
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
                                placeholder="e.g. Please leave with security, call before delivery..." 
                                class="w-full px-4 py-3 bg-ivory-50/50 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                            >
                        </div>
                    </div>
                </div>

                <!-- Section 2: Payment Method (Cash on Delivery Only) -->
                <div class="bg-white rounded-2xl border border-ivory-200 p-6 sm:p-8 shadow-sm space-y-4">
                    <div class="flex items-center space-x-3 border-b border-ivory-200 pb-4">
                        <span class="w-8 h-8 rounded-full bg-maroon-100 text-maroon-800 flex items-center justify-center font-bold text-xs">2</span>
                        <div>
                            <h2 class="font-serif text-lg font-bold text-gray-900">Payment Option</h2>
                            <p class="text-[11px] text-gray-500">Pay safely in cash or UPI when your order is delivered</p>
                        </div>
                    </div>

                    <!-- Exclusive Cash on Delivery Selection -->
                    <div class="p-5 rounded-2xl border-2 border-maroon-800 bg-maroon-50/30 flex items-start space-x-4">
                        <input 
                            type="radio" 
                            name="payment_method" 
                            value="Cash on Delivery (COD)" 
                            checked 
                            class="mt-1 text-maroon-800 focus:ring-maroon-800 h-4 w-4"
                        >
                        <div class="space-y-1.5 flex-1">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-sm text-gray-900 flex items-center space-x-2">
                                    <i class="fa-solid fa-hand-holding-dollar text-gold-600"></i>
                                    <span>Cash on Delivery (COD)</span>
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 uppercase tracking-wider">
                                    Zero Extra Fee
                                </span>
                            </div>
                            <p class="text-xs text-gray-600 leading-relaxed">
                                No online payment or card needed. You pay the exact order amount in cash or via UPI directly to the courier agent upon doorstep delivery.
                            </p>
                            <div class="flex items-center space-x-3 pt-2 text-[11px] text-gray-500">
                                <span><i class="fa-solid fa-truck-fast text-gold-600 mr-1"></i> Pan-India Express Delivery</span>
                                <span>•</span>
                                <span><i class="fa-solid fa-box-open text-gold-600 mr-1"></i> Open & Inspect Package</span>
                            </div>
                        </div>
                    </div>

                    <!-- Email Notification Indicator -->
                    <div class="mt-4 p-3.5 rounded-xl bg-ivory-100 border border-ivory-200 text-[11px] text-gray-600 flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-envelope-circle-check text-gold-600 text-sm"></i>
                            <span>Order confirmation notification will be auto-mailed to <strong><?= ADMIN_ORDER_EMAIL ?></strong></span>
                        </div>
                        <span class="text-emerald-700 font-bold">Automation Active</span>
                    </div>
                </div>

            </div>

            <!-- Right: Order Summary Sticky Card (5 cols) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl border border-ivory-200 p-6 shadow-md sticky top-24 space-y-5">
                    
                    <h3 class="font-serif text-lg font-bold text-gray-900 border-b border-ivory-200 pb-3">
                        Order Summary (<?= $cart->getTotalCount() ?> <?= $cart->getTotalCount() === 1 ? 'Piece' : 'Pieces' ?>)
                    </h3>

                    <!-- Mini Cart Items List -->
                    <div class="max-h-64 overflow-y-auto divide-y divide-ivory-100 pr-1">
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
                                <span>Festive Coupon (<?= htmlspecialchars($activeCoupon['code']) ?>)</span>
                                <span>-₹<?= number_format($discount) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="flex justify-between text-gray-600">
                            <span>Express Shipping</span>
                            <span>
                                <?php if ($shipping === 0.0): ?>
                                    <span class="text-emerald-700 font-bold uppercase text-[10px]">Free Delivery</span>
                                <?php else: ?>
                                    <span class="font-bold text-gray-900">₹<?= number_format($shipping) ?></span>
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="flex justify-between text-gray-600">
                            <span>Payment Surcharge</span>
                            <span class="text-emerald-700 font-bold uppercase text-[10px]">₹0 (Free COD)</span>
                        </div>
                    </div>

                    <!-- Total Amount Payable -->
                    <div class="pt-3 border-t border-ivory-200 flex items-baseline justify-between">
                        <div>
                            <span class="font-serif text-base font-bold text-gray-900 block">Total Payable at Doorstep</span>
                            <span class="text-[10px] text-gray-400">All taxes included</span>
                        </div>
                        <span class="font-serif text-3xl font-extrabold text-maroon-900">
                            ₹<?= number_format($total) ?>
                        </span>
                    </div>

                    <!-- Confirm Order Button -->
                    <button 
                        type="submit" 
                        id="submit-order-btn"
                        class="w-full py-4 px-6 rounded-xl bg-gradient-to-r from-[#800020] to-[#4a0013] hover:opacity-95 text-white font-bold text-sm tracking-wide shadow-xl shadow-maroon-900/30 transition-all flex items-center justify-center space-x-2"
                    >
                        <i class="fa-solid fa-lock text-gold-400 text-xs"></i>
                        <span>Confirm Cash on Delivery Order (₹<?= number_format($total) ?>)</span>
                    </button>

                    <p class="text-[10px] text-center text-gray-400 leading-relaxed">
                        By placing this order, you agree to inspect the parcel upon delivery and pay the exact sum of ₹<?= number_format($total) ?> to the delivery courier.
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
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Placing Order & Sending Notification...';
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
