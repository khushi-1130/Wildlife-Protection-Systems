<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="relative bg-gray-50">
<!-- <?php include('navbar.php'); ?> -->

<!-- Background Image Layer -->
<div class="absolute inset-0 z-0 min-h-screen">
  <img src="images/loginback.jpg" alt="Background" class="w-full h-full object-cover opacity-90" />
</div>

<div class="relative z-10 min-h-[calc(100vh-64px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-lg">
        <div class="text-center">
            <img src="videos/logo.png" alt="Logo" class="mx-auto mb-4 h-20 w-auto" />
            <h2 class="mt-6 text-3xl font-bold text-gray-900">Sign in to your account</h2>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="text-red-600 text-sm mb-4">
                Invalid email or password
            </div>
        <?php endif; ?>

        <form method="POST" action="login_process.php">
            <div class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="you@example.com" required>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" id="password" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="••••••••" required>
                </div>

                <div>
                    <button type="submit" class="w-full py-2 px-4 bg-green-600 text-white rounded-md hover:bg-green-700">Sign in</button>
                </div>
            </div>
        </form>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                Don't have an account? <a href="register.php" class="text-green-600 hover:text-green-500">Register here</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>