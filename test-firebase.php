<?php
/**
 * Firebase Firestore Configuration & Diagnosis Tool
 */
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/firestore.php';

$firestore = new FirestoreService();
$config = require __DIR__ . '/config/firebase.php';
$isConfigured = $firestore->isConfigured();
$storageMode = $firestore->getStorageMode();

$testResult = null;
if (isset($_POST['test_connection'])) {
    $sampleOrder = [
        'order_id'      => 'TEST-ORD-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
        'status'        => 'Test',
        'created_at'    => date('c'),
        'customer_info' => [
            'full_name' => 'Test User',
            'email'     => 'test@example.com',
            'phone'     => '9876543210',
            'address'   => 'Test Street 101',
            'city'      => 'New Delhi',
            'state'     => 'Delhi',
            'pincode'   => '110001'
        ],
        'items' => [
            [
                'product_id' => 1,
                'name'       => 'Test Anarkali Suit',
                'size'       => 'M',
                'unit_price' => 3999,
                'quantity'   => 1
            ]
        ],
        'financials' => [
            'total_amount' => 3999,
            'currency'     => 'INR'
        ],
        'payment' => [
            'method' => 'Test Simulation',
            'status' => 'Success'
        ]
    ];

    $testResult = $firestore->createOrder($sampleOrder);
}

// Fetch local fallback orders
$localOrders = $firestore->getLocalOrders();

$pageTitle = 'Database & Firebase Status | Suhaan Ethnic Studio';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Developer Diagnostics</span>
        <h1 class="font-serif text-3xl font-bold text-maroon-900 mt-1">Google Cloud Firestore / Database Status</h1>
        <p class="text-xs text-gray-500 mt-1">Verify your database connection, credentials, and stored orders</p>
    </div>

    <!-- Status Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-ivory-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-gray-400 block mb-1">Active Storage Engine</span>
            <div class="text-lg font-bold flex items-center space-x-2 <?= $storageMode === 'firestore' ? 'text-emerald-700' : 'text-amber-700' ?>">
                <span class="w-3 h-3 rounded-full <?= $storageMode === 'firestore' ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500' ?>"></span>
                <span><?= $storageMode === 'firestore' ? 'Firestore (Live REST)' : 'Local Mock File' ?></span>
            </div>
            <p class="text-[11px] text-gray-500 mt-2">
                <?= $storageMode === 'firestore' ? 'Real-time sync to Google Cloud Firestore is enabled.' : 'Operating in fallback mode (data/orders.json).' ?>
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-ivory-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-gray-400 block mb-1">Firebase Project ID</span>
            <div class="text-base font-mono font-bold text-gray-800 truncate">
                <?= htmlspecialchars($config['project_id']) ?>
            </div>
            <p class="text-[11px] text-gray-500 mt-2">
                Configured in <code>config/firebase.php</code>
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-ivory-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-gray-400 block mb-1">Total Stored Orders</span>
            <div class="text-2xl font-serif font-bold text-maroon-900">
                <?= count($localOrders) ?> Orders
            </div>
            <p class="text-[11px] text-gray-500 mt-2">
                Saved in local JSON file (can be previewed below)
            </p>
        </div>
    </div>

    <!-- Test Write Trigger -->
    <div class="bg-white p-6 rounded-2xl border border-ivory-200 shadow-sm mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-serif font-bold text-base text-gray-900">Send Test Write Request</h3>
                <p class="text-xs text-gray-500 mt-0.5">Submits a sample order payload to check if the database accepts records without error.</p>
            </div>
            <form method="POST">
                <button type="submit" name="test_connection" class="px-5 py-2.5 rounded-xl bg-maroon-800 hover:bg-maroon-900 text-white font-bold text-xs tracking-wide shadow-sm flex items-center space-x-2 transition-all">
                    <i class="fa-solid fa-paper-plane text-gold-400"></i>
                    <span>Execute Test Write</span>
                </button>
            </form>
        </div>

        <?php if ($testResult): ?>
            <div class="mt-6 p-4 rounded-xl border <?= $testResult['success'] ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-red-50 border-red-300 text-red-900' ?>">
                <div class="font-bold text-xs flex items-center space-x-2">
                    <i class="fa-solid <?= $testResult['success'] ? 'fa-circle-check text-emerald-600' : 'fa-circle-xmark text-red-600' ?>"></i>
                    <span><?= htmlspecialchars($testResult['message']) ?></span>
                </div>
                <div class="text-[11px] mt-2 font-mono bg-white/70 p-3 rounded-lg overflow-x-auto">
                    Mode: <?= htmlspecialchars($testResult['mode']) ?> | Order ID: <?= htmlspecialchars($testResult['id'] ?? 'N/A') ?>
                    <?php if (!empty($testResult['fallback_reason'])): ?>
                        <div class="text-red-700 mt-1">Fallback Reason: <?= htmlspecialchars($testResult['fallback_reason']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- How to Connect Firebase Guide -->
    <div class="bg-ivory-100/70 p-6 sm:p-8 rounded-2xl border border-ivory-300 space-y-4 mb-8">
        <h3 class="font-serif font-bold text-lg text-maroon-900 flex items-center space-x-2">
            <i class="fa-brands fa-google text-gold-600"></i>
            <span>How to Connect Your Real Firebase Project:</span>
        </h3>
        <ol class="list-decimal pl-5 text-xs text-gray-700 space-y-2 leading-relaxed">
            <li>Open the <a href="https://console.firebase.google.com/" target="_blank" class="text-maroon-800 font-bold underline">Firebase Console</a> and select or create your project.</li>
            <li>In the left menu, click <strong>Firestore Database</strong> and click <strong>Create Database</strong>. Choose <em>Test Mode</em> (or configure rules to allow read/write for your collection).</li>
            <li>Go to <strong>Project Settings</strong> (gear icon at top left) &rarr; <strong>General</strong> tab.</li>
            <li>Copy your <strong>Project ID</strong> and <strong>Web API Key</strong>.</li>
            <li>Open <code>config/firebase.php</code> in this project and replace:
                <pre class="bg-white p-3 rounded-lg border border-ivory-300 font-mono text-[11px] text-maroon-900 mt-1">
'project_id' => 'your-actual-firebase-project-id',
'api_key'    => 'AIzaSyYourActualApiKeyHere',</pre>
            </li>
            <li>Refresh this page, and all orders will instantly sync straight to your Cloud Firestore <code>orders</code> collection!</li>
        </ol>
    </div>

    <!-- Stored Orders Inspector -->
    <div class="bg-white rounded-2xl border border-ivory-200 overflow-hidden shadow-sm">
        <div class="p-6 border-b border-ivory-200 flex items-center justify-between">
            <h3 class="font-serif font-bold text-base text-gray-900">Recent Stored Orders</h3>
            <span class="text-xs text-gray-500"><?= count($localOrders) ?> total in fallback store</span>
        </div>

        <?php if (empty($localOrders)): ?>
            <div class="p-8 text-center text-xs text-gray-500">
                No orders placed yet. Add an Indian suit to your cart and complete checkout to see it appear here!
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="bg-ivory-50 text-gray-600 border-b border-ivory-200">
                            <th class="p-3">Order ID</th>
                            <th class="p-3">Customer</th>
                            <th class="p-3">City / State</th>
                            <th class="p-3">Items</th>
                            <th class="p-3">Amount</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-right">View</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ivory-100">
                        <?php foreach (array_reverse($localOrders) as $ord): ?>
                            <tr>
                                <td class="p-3 font-mono font-bold text-maroon-900"><?= htmlspecialchars($ord['order_id']) ?></td>
                                <td class="p-3 font-medium text-gray-900"><?= htmlspecialchars($ord['customer_info']['full_name']) ?></td>
                                <td class="p-3 text-gray-600"><?= htmlspecialchars($ord['customer_info']['city']) ?>, <?= htmlspecialchars($ord['customer_info']['state']) ?></td>
                                <td class="p-3 text-gray-600"><?= count($ord['items'] ?? []) ?> items</td>
                                <td class="p-3 font-bold text-gray-900">₹<?= number_format($ord['financials']['total_amount'] ?? 0) ?></td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        <?= htmlspecialchars($ord['status'] ?? 'Ordered') ?>
                                    </span>
                                </td>
                                <td class="p-3 text-right">
                                    <a href="order-success.php?order_id=<?= urlencode($ord['order_id']) ?>" class="text-maroon-800 underline font-semibold">Receipt</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

