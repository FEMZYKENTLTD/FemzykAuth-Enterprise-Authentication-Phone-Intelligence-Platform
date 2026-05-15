<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';

$auth = new Auth();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
        $result = $auth->register($_POST['username'], $_POST['email'], $_POST['password']);
        $message = $result['message'];
    } elseif (isset($_POST['login'])) {
        $result = $auth->login($_POST['email'], $_POST['password']);
        if ($result['success']) {
            header("Location: dashboard.php");
            exit;
        }
        $message = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enterprise Auth System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-950 text-zinc-200">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full mx-4">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold tracking-tight">AetherAuth</h1>
                <p class="text-zinc-400 mt-2">Enterprise Authentication Platform</p>
            </div>

            <?php if ($message): ?>
                <div class="mb-6 p-4 bg-zinc-900 border border-zinc-800 rounded-xl text-sm">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-8">
                <!-- Login Form -->
                <form method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Email</label>
                        <input type="email" name="email" required 
                               class="w-full px-4 py-3 bg-zinc-950 border border-zinc-800 rounded-xl focus:outline-none focus:border-zinc-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Password</label>
                        <input type="password" name="password" required 
                               class="w-full px-4 py-3 bg-zinc-950 border border-zinc-800 rounded-xl focus:outline-none focus:border-zinc-600">
                    </div>
                    <button type="submit" name="login" 
                            class="w-full bg-white text-zinc-950 py-3 rounded-xl font-semibold hover:bg-zinc-200 transition-colors">
                        Sign In
                    </button>
                </form>

                <div class="my-6 flex items-center">
                    <div class="flex-1 border-t border-zinc-800"></div>
                    <span class="px-4 text-xs text-zinc-500">OR</span>
                    <div class="flex-1 border-t border-zinc-800"></div>
                </div>

                <!-- Register Form -->
                <form method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Username</label>
                        <input type="text" name="username" required 
                               class="w-full px-4 py-3 bg-zinc-950 border border-zinc-800 rounded-xl focus:outline-none focus:border-zinc-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Email</label>
                        <input type="email" name="email" required 
                               class="w-full px-4 py-3 bg-zinc-950 border border-zinc-800 rounded-xl focus:outline-none focus:border-zinc-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Password</label>
                        <input type="password" name="password" required minlength="8"
                               class="w-full px-4 py-3 bg-zinc-950 border border-zinc-800 rounded-xl focus:outline-none focus:border-zinc-600">
                    </div>
                    <button type="submit" name="register" 
                            class="w-full bg-zinc-800 hover:bg-zinc-700 py-3 rounded-xl font-medium transition-colors">
                        Create Account
                    </button>
                </form>
            </div>
            
            <p class="text-center text-xs text-zinc-500 mt-8">
                Built with security best practices • Portfolio Project
            </p>
        </div>
    </div>
</body>
</html>