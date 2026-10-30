<?php
/**
 * Process Order & Save to Google Cloud Firestore (or local fallback)
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/cart.php';
require_once __DIR__ . '/../includes/firestore.php';

$cart = new Cart();
$cartItems = $cart->getItems();

// Verify cart is not empty
if (empty($cartItems)) {
    $_SESSION['checkout_error'] = 'Your shopping bag is empty. Please add items before checking out.';
    header('Location: ../cart.php');
    exit;
}

// Only accept POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../checkout.php');
    exit;
}

// Sanitize & Validate Customer Input
$name     = trim($_POST['full_name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$address  = trim($_POST['address'] ?? '');
$city     = trim($_POST['city'] ?? '');
$state    = trim($_POST['state'] ?? '');
$pincode  = trim($_POST['pincode'] ?? '');
$notes    = trim($_POST['notes'] ?? '');
$paymentMethod = trim($_POST['payment_method'] ?? 'instant_checkout');

// Sanitize inputs for display/storage
$name     = strip_tags($name);
$email    = filter_var($email, FILTER_SANITIZE_EMAIL);
$phone    = preg_replace('/[^0-9]/', '', $phone);
$address  = strip_tags($address);
$city     = strip_tags($city);
$state    = strip_tags($state);
$pincode  = preg_replace('/[^0-9]/', '', $pincode);
$notes    = strip_tags($notes);

// Simple validation
if (empty($name) || empty($phone) || empty($address) || empty($city) || empty($pincode)) {
    $_SESSION['checkout_error'] = 'Please fill in all required delivery details (Name, Phone, Address, City, PIN Code).';
    header('Location: ../checkout.php');
    exit;
}

// -------------------------------------------------------------
// PAYMENT GATEWAY INTEGRATION HOOK
// -------------------------------------------------------------
/**
 * TODO: Insert your Payment Gateway (Razorpay / Stripe / PhonePe / Paytm) here!
 * 
 * Example Razorpay flow:
 * if ($paymentMethod === 'online_razorpay') {
 *     $razorpayOrderId = $api->order->create([
 *         'receipt' => $orderId,
 *         'amount' => $totalAmount * 100, // in paise
 *         'currency' => 'INR'
 *     ]);
 *     // Redirect user or verify signature here.
 * }
 * 
 * For now, this is in 'Instant Auto-Purchase' mode as requested.
 * The order is immediately registered and marked as confirmed.
 */
$paymentStatus = ($paymentMethod === 'cod') ? 'Cash on Delivery (Pending Delivery)' : 'Confirmed (Instant Purchase)';

// Calculate Financials
$subtotal = $cart->getSubtotal();
$discount = $cart->getDiscount();
$shipping = $cart->getShippingFee();
$totalAmount = $cart->getTotal();
$coupon = $cart->getCoupon();

// Auto-generate Unique Order ID (e.g. SUHAAN-ORD-2026-A1B2)
$orderId = 'SUHAAN-ORD-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

// Prepare item list for database
$formattedItems = [];
foreach ($cartItems as $item) {
    $formattedItems[] = [
        'product_id'  => (int)$item['product_id'],
        'name'        => (string)$item['name'],
        'category'    => (string)$item['category'],
        'size'        => (string)$item['size'],
        'unit_price'  => (float)$item['price'],
        'quantity'    => (int)$item['quantity'],
        'subtotal'    => (float)($item['price'] * $item['quantity']),
        'image'       => (string)$item['image'],
        'fabric'      => (string)($item['fabric'] ?? 'Indian Ethnic Fabric')
    ];
}

// Complete Order Payload for Google Cloud Firestore
$orderPayload = [
    'order_id'       => $orderId,
    'status'         => 'Ordered',
    'created_at'     => date('c'),
    'customer_info'  => [
        'full_name'   => $name,
        'email'       => $email,
        'phone'       => $phone,
        'address'     => $address,
        'city'        => $city,
        'state'       => $state,
        'pincode'     => $pincode,
        'notes'       => $notes
    ],
    'items'          => $formattedItems,
    'financials'     => [
        'subtotal'       => (float)$subtotal,
        'discount'       => (float)$discount,
        'shipping'       => (float)$shipping,
        'total_amount'   => (float)$totalAmount,
        'currency'       => CURRENCY_CODE,
        'coupon_applied' => $coupon ? $coupon['code'] : null
    ],
    'payment'        => [
        'method' => $paymentMethod,
        'status' => $paymentStatus
    ]
];

// Save to Firestore (or local JSON fallback)
$firestore = new FirestoreService();
$saveResult = $firestore->createOrder($orderPayload);

// Store last order in session for immediate receipt rendering
$_SESSION['latest_order'] = $orderPayload;
$_SESSION['latest_order_storage'] = $saveResult['mode'] ?? 'local_fallback';
$_SESSION['latest_order_message'] = $saveResult['message'] ?? '';

// Empty Cart upon successful order placement
$cart->clear();

// Redirect to confirmation page
header('Location: ../order-success.php?order_id=' . urlencode($orderId));
exit;

