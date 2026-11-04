<?php
/**
 * Krira - Customer Registration / Signup Page
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/auth.php';

$auth = new AuthService();
if ($auth->isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Create Your Krira Account | ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$redirectTo = $_GET['redirect'] ?? 'index.php';
?>

<div class="max-w-md mx-auto px-4 py-14 sm:py-20">
    <div class="bg-white rounded-3xl border border-ivory-200 p-8 sm:p-10 shadow-xl relative overflow-hidden">
        <!-- Decorative top bar -->
        <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-amber-400 via-maroon-800 to-amber-500"></div>

        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-[#800020] to-[#4a0013] text-gold-400 flex items-center justify-center text-xl mx-auto mb-3 shadow-md">
                <i class="fa-solid fa-crown"></i>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-maroon-900">Join Krira</h1>
            <p class="text-xs text-gray-500 mt-1">Create an account for one-click orders, tracking & exclusive offers</p>
        </div>

        <?php if (!empty($_SESSION['auth_error'])): ?>
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-circle-exclamation text-base"></i>
                    <span><?= htmlspecialchars($_SESSION['auth_error']) ?></span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <?php unset($_SESSION['auth_error']); ?>
        <?php endif; ?>

        <form action="actions/auth-actions.php" method="POST" class="space-y-4 text-xs" onsubmit="return validateSignupForm(this);">
            <input type="hidden" name="action" value="signup">
            <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($redirectTo) ?>">

            <div>
                <label class="block font-bold text-gray-700 mb-1 uppercase tracking-wider text-[11px]">Full Name *</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-3 text-gray-400"><i class="fa-regular fa-user"></i></span>
                    <input 
                        type="text" 
                        name="name" 
                        required 
                        placeholder="e.g. Priya Sharma" 
                        class="w-full pl-10 pr-4 py-2.5 bg-ivory-50/60 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                    >
                </div>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1 uppercase tracking-wider text-[11px]">Email Address *</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-3 text-gray-400"><i class="fa-regular fa-envelope"></i></span>
                    <input 
                        type="email" 
                        name="email" 
                        required 
                        placeholder="priya@example.com" 
                        class="w-full pl-10 pr-4 py-2.5 bg-ivory-50/60 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                    >
                </div>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1 uppercase tracking-wider text-[11px]">Mobile Number (10 Digits)</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-3 text-gray-400 font-bold text-[11px]">+91</span>
                    <input 
                        type="tel" 
                        name="phone" 
                        pattern="[0-9]{10}"
                        placeholder="9876543210" 
                        class="w-full pl-12 pr-4 py-2.5 bg-ivory-50/60 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                    >
                </div>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1 uppercase tracking-wider text-[11px]">Password (min 6 characters) *</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-3 text-gray-400"><i class="fa-solid fa-lock"></i></span>
                    <input 
                        type="password" 
                        id="signup-pwd"
                        name="password" 
                        required 
                        minlength="6"
                        placeholder="••••••••" 
                        class="w-full pl-10 pr-4 py-2.5 bg-ivory-50/60 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                    >
                </div>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1 uppercase tracking-wider text-[11px]">Confirm Password *</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-3 text-gray-400"><i class="fa-solid fa-check-double"></i></span>
                    <input 
                        type="password" 
                        id="signup-confirm-pwd"
                        name="confirm_password" 
                        required 
                        minlength="6"
                        placeholder="••••••••" 
                        class="w-full pl-10 pr-4 py-2.5 bg-ivory-50/60 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                    >
                </div>
            </div>

            <div class="pt-2">
                <button 
                    type="submit" 
                    class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-[#800020] to-[#4a0013] hover:opacity-95 text-white font-bold text-sm tracking-wide shadow-lg shadow-maroon-900/20 transition-all flex items-center justify-center space-x-2"
                >
                    <span>Create My Krira Account</span>
                    <i class="fa-solid fa-arrow-right text-xs text-gold-400"></i>
                </button>
            </div>
        </form>

        <div class="mt-8 pt-6 border-t border-ivory-200 text-center text-xs text-gray-600">
            Already have an account? 
            <a href="login.php<?= !empty($redirectTo) ? '?redirect=' . urlencode($redirectTo) : '' ?>" class="font-bold text-maroon-800 hover:underline">
                Sign In
            </a>
        </div>
    </div>
</div>

<script>
function validateSignupForm(form) {
    const p1 = document.getElementById('signup-pwd').value;
    const p2 = document.getElementById('signup-confirm-pwd').value;
    if (p1 !== p2) {
        alert('Passwords do not match. Please verify your password.');
        return false;
    }
    return true;
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

