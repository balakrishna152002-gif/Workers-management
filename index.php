<?php
/**
 * StaffPortal - Entry Terminal
 * File Path: index.php
 */
session_start();

// Redirect logged-in sessions automatically
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: employee_dashboard.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StaffPortal - Secure Access Terminal</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen px-4 font-sans">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100">
        <div class="bg-blue-600 p-6 text-center text-white">
            <h1 class="text-2xl font-black tracking-wide">StaffPortal</h1>
            <p class="text-xs text-blue-100 mt-1 uppercase tracking-widest font-semibold">Secure Workforce Authentication</p>
        </div>

        <div class="p-8">
            <?php if (isset($_SESSION['login_error'])): ?>
                <div class="mb-5 p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold rounded-lg flex items-center gap-2">
                    <span>⚠️</span>
                    <span><?php echo htmlspecialchars($_SESSION['login_error']); unset($_SESSION['login_error']); ?></span>
                </div>
            <?php endif; ?>

            <form action="login_process.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Corporate Email Address</label>
                    <input type="email" name="email" required placeholder="john.doe@company.com" 
                           class="w-full p-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 bg-gray-50 text-gray-900 focus:outline-hidden">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Secure Password</label>
                    <input type="password" name="password" required placeholder="••••••••" 
                           class="w-full p-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 bg-gray-50 text-gray-900 focus:outline-hidden">
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl text-sm transition-all transform active:scale-[0.99] cursor-pointer">
                    Authenticate Account
                </button>
            </form>
        </div>
    </div>

</body>
</html>