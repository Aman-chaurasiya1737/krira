<?php
/**
 * Order Success & Confirmation Invoice Page
 */
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/firestore.php';

$orderId = trim($_GET['order_id'] ?? '');

$firestore = new FirestoreService();
$order = null;

// Try loading from session first if just placed
if (!empty($_SESSION['latest_order']) && $_SESSION['latest_order']['order_id'] === $orderId) {
    $order = $_SESSION['latest_order'];
    $storageMode = $_SESSION['latest_order_storage'] ?? $firestore->getStorageMode();
    $storageMessage = $_SESSION['latest_order_message'] ?? '';
} else {
    // Attempt loading from Firestore or local fallback
    $order = $firestore->getOrder($orderId);
    $storageMode = $firestore->getStorageMode();
    $storageMessage = '';
}

if (!$order) {
    // Fallback display if order ID not found
    header('Location: index.php');
    exit;
}

$pageTitle = 'Order Confirmed #' . $orderId . ' | Suhaan Ethnic Studio';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <!-- Celebratory Banner -->
    <div class="text-center mb-8 no-print">
        <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-3xl mx-auto mb-4 shadow-lg border-2 border-emerald-300 animate-bounce">
            <i class="fa-solid fa-check"></i>
        </div>
        <span class="text-xs font-bold uppercase tracking-widest text-gold-700">Order Placed Automatically</span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-maroon-900 mt-1">
            Thank You for Shopping With Suhaan!
        </h1>
        <p class="text-xs sm:text-sm text-gray-600 mt-2 max-w-lg mx-auto">
            Your ethnic suit order has been confirmed and registered in our database. We are preparing your outfit with delicate care.
        </p>

        <!-- Database Storage Status Banner -->
        <div class="mt-4 inline-flex items-center space-x-2 px-4 py-2 rounded-xl text-xs font-semibold border <?= $storageMode === 'firestore' ? 'bg-emerald-50 text-emerald-800 border-emerald-300' : 'bg-amber-50 text-amber-800 border-amber-300' ?>">
            <i class="fa-solid fa-database text-gold-600"></i>
            <span>
                Database Status: 
                <strong><?= $storageMode === 'firestore' ? 'Saved to Google Cloud Firestore' : 'Saved in Local Fallback File (data/orders.json)' ?></strong>
            </span>
        </div>
    </div>

    <!-- Printable Invoice Receipt Box -->
    <div id="invoice-print-area" class="bg-white rounded-2xl border border-ivory-200 p-6 sm:p-10 shadow-lg space-y-8">
        
        <!-- Invoice Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-ivory-200 pb-6 gap-4">
            <div>
                <div class="flex items-center space-x-3 mb-1">
                    <div class="w-8 h-8 rounded-full bg-maroon-800 text-gold-400 flex items-center justify-center font-bold text-sm">
                        <i class="fa-solid fa-gem"></i>
                    </div>
                    <span class="font-serif text-2xl font-bold text-maroon-900">SUHAAN</span>
                </div>
                <div class="text-[11px] text-gray-500">
                    <?= STORE_ADDRESS ?><br>
                    Phone: <?= STORE_PHONE ?> | Email: <?= STORE_EMAIL ?>
                </div>
            </div>

            <div class="sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-gray-400 block">Order Receipt</span>
                <span class="font-mono text-sm font-bold text-maroon-800 block"><?= htmlspecialchars($order['order_id']) ?></span>
                <span class="text-xs text-gray-500 block">Date: <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></span>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 uppercase">
                    Status: <?= htmlspecialchars($order['status']) ?>
                </span>
            </div>
        </div>

        <!-- Customer & Shipping Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 bg-ivory-50/50 p-5 rounded-xl border border-ivory-200 text-xs">
            <div>
                <span class="font-bold text-gray-900 uppercase tracking-wider block mb-2 text-[10px]">
                    Delivery Destination
                </span>
                <div class="text-gray-800 font-bold text-sm mb-1">
                    <?= htmlspecialchars($order['customer_info']['full_name']) ?>
                </div>
                <div class="text-gray-600 leading-relaxed">
                    <?= nl2br(htmlspecialchars($order['customer_info']['address'])) ?><br>
                    <?= htmlspecialchars($order['customer_info']['city']) ?>, <?= htmlspecialchars($order['customer_info']['state']) ?> - <strong><?= htmlspecialchars($order['customer_info']['pincode']) ?></strong><br>
                    Phone: <strong>+91 <?= htmlspecialchars($order['customer_info']['phone']) ?></strong>
                    <?php if (!empty($order['customer_info']['email'])): ?>
                        <br>Email: <?= htmlspecialchars($order['customer_info']['email']) ?>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <span class="font-bold text-gray-900 uppercase tracking-wider block mb-2 text-[10px]">
                    Payment & Delivery Details
                </span>
                <div class="space-y-1.5 text-gray-600">
                    <div>Payment Mode: <strong class="text-gray-800"><?= htmlspecialchars($order['payment']['method'] ?? 'Instant Purchase') ?></strong></div>
                    <div>Payment Status: <strong class="text-emerald-700"><?= htmlspecialchars($order['payment']['status'] ?? 'Confirmed') ?></strong></div>
                    <div>Estimated Delivery: <strong class="text-gray-800"><?= date('d M', strtotime('+3 days')) ?> - <?= date('d M Y', strtotime('+5 days')) ?></strong></div>
                    <?php if (!empty($order['customer_info']['notes'])): ?>
                        <div class="pt-2 text-[11px] text-gray-500">
                            <em>Instructions: "<?= htmlspecialchars($order['customer_info']['notes']) ?>"</em>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Ordered Items Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-ivory-100 text-maroon-900 font-bold border-b border-ivory-300">
                        <th class="p-3">Item Details</th>
                        <th class="p-3">Size</th>
                        <th class="p-3 text-center">Qty</th>
                        <th class="p-3 text-right">Unit Price</th>
                        <th class="p-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ivory-200">
                    <?php foreach ($order['items'] as $item): ?>
                        <tr>
                            <td class="p-3">
                                <div class="flex items-center space-x-3">
                                    <?php if (!empty($item['image'])): ?>
                                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="thumbnail" class="w-10 h-12 object-cover rounded border border-gray-200">
                                    <?php endif; ?>
                                    <div>
                                        <div class="font-bold text-gray-900"><?= htmlspecialchars($item['name']) ?></div>
                                        <div class="text-[10px] text-gray-500"><?= htmlspecialchars($item['category'] ?? 'Ethnic Suit') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3 font-semibold text-gray-700"><?= htmlspecialchars($item['size']) ?></td>
                            <td class="p-3 text-center font-bold text-gray-800"><?= $item['quantity'] ?></td>
                            <td class="p-3 text-right text-gray-600">₹<?= number_format($item['unit_price']) ?></td>
                            <td class="p-3 text-right font-bold text-maroon-900">₹<?= number_format($item['subtotal'] ?? ($item['unit_price'] * $item['quantity'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Totals & Price Calculations -->
        <div class="flex justify-end pt-4 border-t border-ivory-200">
            <div class="w-full sm:w-72 space-y-2 text-xs">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal:</span>
                    <span class="font-bold text-gray-800">₹<?= number_format($order['financials']['subtotal']) ?></span>
                </div>

                <?php if (!empty($order['financials']['discount']) && $order['financials']['discount'] > 0): ?>
                    <div class="flex justify-between text-emerald-700">
                        <span>Coupon Discount:</span>
                        <span>-₹<?= number_format($order['financials']['discount']) ?></span>
                    </div>
                <?php endif; ?>

                <div class="flex justify-between text-gray-600">
                    <span>Shipping:</span>
                    <span><?= ($order['financials']['shipping'] == 0) ? 'Free' : '₹' . number_format($order['financials']['shipping']) ?></span>
                </div>

                <div class="flex justify-between text-sm font-bold text-maroon-900 pt-2 border-t border-ivory-200">
                    <span>Total Amount:</span>
                    <span class="font-serif text-lg">₹<?= number_format($order['financials']['total_amount']) ?></span>
                </div>
            </div>
        </div>

        <!-- Footnote inside invoice -->
        <div class="pt-6 border-t border-ivory-100 text-[11px] text-gray-400 text-center">
            This is an electronically generated invoice from Suhaan Ethnic Studio. For inquiries, reach out at <?= STORE_PHONE ?>.
        </div>

    </div>

    <!-- Actions (No Print) -->
    <div class="mt-8 flex flex-wrap items-center justify-center gap-4 no-print">
        <button 
            type="button" 
            onclick="window.print()" 
            class="px-6 py-3 rounded-xl border border-maroon-800 text-maroon-800 hover:bg-maroon-50 font-bold text-xs flex items-center space-x-2 transition-all shadow-sm"
        >
            <i class="fa-solid fa-print"></i>
            <span>Print Invoice / Download PDF</span>
        </button>

        <a 
            href="index.php" 
            class="px-8 py-3 rounded-xl bg-maroon-gradient hover:opacity-95 text-white font-bold text-xs tracking-wide shadow-lg shadow-maroon-900/20 flex items-center space-x-2 transition-all"
        >
            <i class="fa-solid fa-bag-shopping text-gold-400"></i>
            <span>Continue Shopping</span>
        </a>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

