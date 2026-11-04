<?php
/**
 * Krira - Firebase Firestore & Automation Diagnostics
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/firestore.php';
require_once __DIR__ . '/includes/mailer.php';

$firestore = new FirestoreService();
$config = require __DIR__ . '/config/firebase.php';
$mailConfig = require __DIR__ . '/config/mail.php';
$isConfigured = $firestore->isConfigured();
$storageMode = $firestore->getStorageMode();

$testResult = null;
$mailTestResult = null;

// Trigger Test Database Write
if (isset($_POST['test_connection'])) {
    $sampleOrder = [
        'order_id'      => 'KRIRA-TEST-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
        'status'        => 'Test',
        'created_at'    => date('c'),
        'customer_info' => [
            'full_name' => 'Chandini Singh (Test)',
            'email'     => 'singhchandini843@gmail.com',
            'phone'     => '9876543210',
            'address'   => 'Test Fashion Boulevard, Chandni Chowk',
            'city'      => 'New Delhi',
            'state'     => 'Delhi',
            'pincode'   => '110006'
        ],
        'items' => [
            [
                'product_id' => 1,
                'name'       => 'Royal Crimson Embroidered Flared Gown Suit',
                'category'   => 'Flared Gown Suits',
                'size'       => 'M',
                'unit_price' => 3999,
                'quantity'   => 1,
                'subtotal'   => 3999
            ]
        ],
        'financials' => [
            'subtotal'     => 3999,
            'discount'     => 0,
            'shipping'     => 0,
            'total_amount' => 3999,
            'currency'     => 'INR'
        ],
        'payment' => [
            'method' => 'Cash on Delivery (COD)',
            'status' => 'Test Record'
        ]
    ];

    $testResult = $firestore->createOrder($sampleOrder);
}

// Trigger Test Email
if (isset($_POST['test_mail'])) {
    $mailer = new OrderMailer();
    $mockOrder = [
        'order_id'      => 'KRIRA-MAIL-TEST',
        'customer_info' => [
            'full_name' => 'Chandini Singh',
            'phone'     => '9876543210',
            'email'     => 'singhchandini843@gmail.com',
            'address'   => '42 Heritage Silk Street, Chandni Chowk',
            'city'      => 'New Delhi',
            'state'     => 'Delhi',
            'pincode'   => '110006',
            'notes'     => 'Test email notification trigger'
        ],
        'items' => [
            [
                'name'       => 'Royal Crimson Embroidered Flared Gown Suit',
                'size'       => 'M',
                'quantity'   => 1,
                'unit_price' => 3999,
                'subtotal'   => 3999
            ]
        ],
        'financials' => [
            'subtotal'     => 3999,
            'discount'     => 0,
            'total_amount' => 3999
        ]
    ];
    $mailTestResult = $mailer->sendOrderNotification($mockOrder);
}

// Fetch local fallback orders & mail logs
$localOrders = $firestore->getLocalOrders();
$mailLogs = file_exists(__DIR__ . '/data/mail_logs.json')
    ? (json_decode(file_get_contents(__DIR__ . '/data/mail_logs.json'), true) ?: [])
    : [];

$pageTitle = 'Database & Mail Diagnostics | ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Admin Dashboard</span>
        <h1 class="font-serif text-3xl font-bold text-maroon-900 mt-1">Krira - Database & Email Automation Status</h1>
        <p class="text-xs text-gray-500 mt-1">Verify Google Cloud Firestore connection and order notification dispatches to singhchandini843@gmail.com</p>
    </div>

    <!-- Status Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-ivory-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-gray-400 block mb-1">Active Database</span>
            <div class="text-base font-bold flex items-center space-x-2 <?= $storageMode === 'firestore' ? 'text-emerald-700' : 'text-amber-700' ?>">
                <span class="w-3 h-3 rounded-full <?= $storageMode === 'firestore' ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500' ?>"></span>
                <span><?= $storageMode === 'firestore' ? 'Firestore (Live REST)' : 'Local Mock File' ?></span>
            </div>
            <p class="text-[11px] text-gray-500 mt-2">
                Project: <strong><?= htmlspecialchars($config['project_id']) ?></strong>
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-ivory-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-gray-400 block mb-1">Web3Forms (Option C)</span>
            <div class="text-base font-bold flex items-center space-x-2 <?= !empty($mailConfig['web3forms_access_key']) ? 'text-emerald-700' : 'text-amber-700' ?>">
                <span class="w-3 h-3 rounded-full <?= !empty($mailConfig['web3forms_access_key']) ? 'bg-emerald-500' : 'bg-amber-500' ?>"></span>
                <span><?= !empty($mailConfig['web3forms_access_key']) ? 'Direct Delivery Ready' : 'Key Needed' ?></span>
            </div>
            <p class="text-[11px] text-gray-500 mt-2 truncate">
                <?= !empty($mailConfig['web3forms_access_key']) ? 'Key configured securely' : 'Enter key in config/web3forms_key.txt' ?>
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-ivory-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-gray-400 block mb-1">Target Recipient</span>
            <div class="text-sm font-mono font-bold text-gray-800 truncate">
                <?= htmlspecialchars($mailConfig['admin_email']) ?>
            </div>
            <p class="text-[11px] text-emerald-600 mt-2 font-medium">
                <i class="fa-solid fa-check-circle mr-1"></i> Customer details mailed on checkout
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-ivory-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-gray-400 block mb-1">Total Mail Dispatches</span>
            <div class="text-2xl font-serif font-bold text-maroon-900">
                <?= count($mailLogs) ?> Emails Logged
            </div>
            <p class="text-[11px] text-gray-500 mt-2">
                Recorded in <code>data/mail_logs.json</code>
            </p>
        </div>
    </div>

    <!-- Action Triggers -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- DB Test -->
        <div class="bg-white p-6 rounded-2xl border border-ivory-200 shadow-sm">
            <h3 class="font-serif font-bold text-base text-gray-900">Test Firestore Database Write</h3>
            <p class="text-xs text-gray-500 mt-1 mb-4">Executes a test write request directly to project <code>krira-a93e7</code>.</p>
            <form method="POST">
                <button type="submit" name="test_connection" class="px-5 py-2.5 rounded-xl bg-maroon-800 hover:bg-maroon-900 text-white font-bold text-xs shadow-sm flex items-center space-x-2 transition-all">
                    <i class="fa-solid fa-database text-gold-400"></i>
                    <span>Execute Database Test Write</span>
                </button>
            </form>
            <?php if ($testResult): ?>
                <div class="mt-4 p-3 rounded-xl border text-xs <?= $testResult['success'] ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-red-50 border-red-300 text-red-900' ?>">
                    <strong><?= $testResult['success'] ? 'Success:' : 'Notice:' ?></strong> <?= htmlspecialchars($testResult['message']) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Email Test -->
        <div class="bg-white p-6 rounded-2xl border border-ivory-200 shadow-sm">
            <h3 class="font-serif font-bold text-base text-gray-900">Test Email Automation</h3>
            <p class="text-xs text-gray-500 mt-1 mb-4">Triggers a test notification email dispatch to <code>singhchandini843@gmail.com</code>.</p>
            <form method="POST">
                <button type="submit" name="test_mail" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#800020] to-[#4a0013] text-white font-bold text-xs shadow-sm flex items-center space-x-2 transition-all">
                    <i class="fa-solid fa-envelope text-gold-400"></i>
                    <span>Trigger Test Email Dispatch</span>
                </button>
            </form>
            <?php if ($mailTestResult): ?>
                <div class="mt-4 p-3 rounded-xl border text-xs <?= $mailTestResult['success'] ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-sky-50 border-sky-300 text-sky-900' ?>">
                    <strong>Status:</strong> <?= htmlspecialchars($mailTestResult['message']) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Mail Logs Inspector -->
    <div class="bg-white rounded-2xl border border-ivory-200 overflow-hidden shadow-sm mb-8">
        <div class="p-6 border-b border-ivory-200 flex items-center justify-between">
            <div>
                <h3 class="font-serif font-bold text-base text-gray-900">Recent Email Notifications Sent</h3>
                <p class="text-xs text-gray-500 mt-0.5">Logs of customer orders automatically mailed to singhchandini843@gmail.com</p>
            </div>
            <span class="text-xs font-bold text-maroon-800"><?= count($mailLogs) ?> Dispatches</span>
        </div>

        <?php if (empty($mailLogs)): ?>
            <div class="p-8 text-center text-xs text-gray-500">
                No orders emailed yet. When a customer completes checkout, the dispatched email record will appear here.
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="bg-ivory-50 text-gray-600 border-b border-ivory-200">
                            <th class="p-3">Order ID</th>
                            <th class="p-3">Customer Name</th>
                            <th class="p-3">Phone</th>
                            <th class="p-3">Amount</th>
                            <th class="p-3">Method</th>
                            <th class="p-3">Dispatched Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ivory-100">
                        <?php foreach (array_reverse(array_slice($mailLogs, -10)) as $log): ?>
                            <tr>
                                <td class="p-3 font-mono font-bold text-maroon-900"><?= htmlspecialchars($log['order_id']) ?></td>
                                <td class="p-3 font-medium text-gray-900"><?= htmlspecialchars($log['customer_name']) ?></td>
                                <td class="p-3 font-bold text-gray-700">+91 <?= htmlspecialchars($log['customer_phone']) ?></td>
                                <td class="p-3 font-bold text-gray-900">₹<?= htmlspecialchars($log['total_amount']) ?></td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        <?= htmlspecialchars($log['delivery_method']) ?>
                                    </span>
                                </td>
                                <td class="p-3 text-gray-500"><?= date('d M, h:i A', strtotime($log['timestamp'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
