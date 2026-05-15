<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';

$auth = new Auth();

if (!$auth->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

if (isset($_GET['logout'])) {
    $auth->logout();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard • AetherAuth</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-950 text-zinc-200">
    <nav class="border-b border-zinc-800">
        <div class="max-w-5xl mx-auto px-6 py-5 flex justify-between items-center">
            <div class="font-semibold text-xl">AetherAuth</div>
            <div class="flex items-center gap-x-4">
                <span class="text-sm text-zinc-400">Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="?logout=1" class="text-sm px-4 py-2 bg-zinc-900 hover:bg-zinc-800 rounded-lg transition-colors">Logout</a>
            </div>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-6 py-12">
        <h1 class="text-4xl font-bold tracking-tight">Dashboard</h1>
        <p class="text-zinc-400 mt-2">You are now authenticated with enterprise-grade security.</p>

        <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-zinc-900 border border-zinc-800 p-8 rounded-2xl">
                <h3 class="font-semibold mb-3">Phone Carrier Detection</h3>
                <p class="text-sm text-zinc-400 mb-6">Integrated Python service for detecting network providers.</p>
                <a href="http://localhost:5000" target="_blank" 
                   class="inline-block px-5 py-2.5 bg-white text-zinc-950 text-sm font-medium rounded-xl hover:bg-zinc-200 transition-colors">
                    Open Phone Detector API
                </a>
            </div>
            
            <div class="bg-zinc-900 border border-zinc-800 p-8 rounded-2xl">
                <h3 class="font-semibold mb-3">Account Security</h3>
                <ul class="text-sm space-y-2 text-zinc-400">
                    <li>✓ Passwords hashed with Argon2id</li>
                    <li>✓ Prepared statements (SQL injection safe)</li>
                    <li>✓ Session regeneration on login</li>
                    <li>✓ Input validation & sanitization</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>