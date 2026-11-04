<?php
/**
 * Krira - Customer Login Page
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/auth.php';

$auth = new AuthService();
if ($auth->isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Login to Your Account | ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$redirectTo = $_GET['redirect'] ?? 'index.php';
?>

<div class="max-w-md mx-auto px-4 py-16 sm:py-24">
    <div class="bg-white rounded-3xl border border-ivory-200 p-8 sm:p-10 shadow-xl relative overflow-hidden">
        <!-- Decorative subtle pattern -->
        <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-amber-400 via-maroon-800 to-amber-500"></div>

        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-[#800020] to-[#4a0013] text-gold-400 flex items-center justify-center text-xl mx-auto mb-3 shadow-md">
                <i class="fa-solid fa-gem"></i>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-maroon-900">Welcome to Krira</h1>
            <p class="text-xs text-gray-500 mt-1">Sign in with your email to access saved orders and express checkout</p>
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

        <?php if (!empty($_SESSION['auth_success'])): ?>
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-circle-check text-base"></i>
                    <span><?= htmlspecialchars($_SESSION['auth_success']) ?></span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <?php unset($_SESSION['auth_success']); ?>
        <?php endif; ?>

        <form action="actions/auth-actions.php" method="POST" class="space-y-5 text-xs">
            <input type="hidden" name="action" value="login">
            <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($redirectTo) ?>">

            <div>
                <label class="block font-bold text-gray-700 mb-1.5 uppercase tracking-wider text-[11px]">Email Address</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-3 text-gray-400"><i class="fa-regular fa-envelope"></i></span>
                    <input 
                        type="email" 
                        name="email" 
                        required 
                        placeholder="you@example.com" 
                        class="w-full pl-10 pr-4 py-3 bg-ivory-50/60 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                    >
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block font-bold text-gray-700 uppercase tracking-wider text-[11px]">Password</label>
                    <a href="#" class="text-maroon-800 hover:underline text-[11px]">Forgot password?</a>
                </div>
                <div class="relative">
                    <span class="absolute left-3.5 top-3 text-gray-400"><i class="fa-solid fa-lock"></i></span>
                    <input 
                        type="password" 
                        name="password" 
                        required 
                        placeholder="••••••••" 
                        class="w-full pl-10 pr-4 py-3 bg-ivory-50/60 border border-ivory-300 rounded-xl focus:ring-2 focus:ring-maroon-800 focus:bg-white transition-all text-xs text-gray-800"
                    >
                </div>
            </div>

            <button 
                type="submit" 
                class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-[#800020] to-[#4a0013] hover:opacity-95 text-white font-bold text-sm tracking-wide shadow-lg shadow-maroon-900/20 transition-all flex items-center justify-center space-x-2"
            >
                <span>Log In</span>
                <i class="fa-solid fa-arrow-right text-xs text-gold-400"></i>
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-ivory-200 text-center text-xs text-gray-600 space-y-3">
            <p>
                Don't have an account yet? 
                <a href="signup.php<?= !empty($redirectTo) ? '?redirect=' . urlencode($redirectTo) : '' ?>" class="font-bold text-maroon-800 hover:underline">
                    Create a Krira account
                </a>
            </p>
            <p>
                <a href="index.php" class="text-gray-400 hover:text-gray-600 text-[11px]">
                    ← Return to Store as Guest
                </a>
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

