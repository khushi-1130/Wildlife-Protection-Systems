<?php
session_start();
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    if (empty($full_name) || empty($email) || empty($password)) {
        $error = 'All fields are required!';
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $error = 'Email already registered!';
        } else {
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (:full_name, :email, :password, :role)");
            $stmt->bindParam(':full_name', $full_name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':role', $role);
            $stmt->execute();

            header("Location: login.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register | Wildlife Protection System</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="relative min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">

<!-- Background Image Layer -->
<div class="absolute inset-0 z-0 min-h-screen">
  <img src="images/loginback.jpg" alt="Background" class="w-full h-full object-cover opacity-90" />
</div>

<div class="relative z-10 max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-lg">
        <div class="text-center">
            <h2 class="mt-6 text-3xl font-bold text-gray-900">Create your account</h2>
        </div>

        <form class="mt-8 space-y-6" method="POST" action="register.php">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" name="full_name" required class="block w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="John Doe" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" required class="block w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="you@example.com" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" required class="block w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="••••••••" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Role</label>
                    <select name="role" required class="block w-full px-3 py-2 border border-gray-300 rounded-md">
                        <option value="user">Public User</option>
                        <option value="volunteer">Volunteer</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
            </div>

            <?php if (isset($error)): ?>
                <div class="text-red-600 text-center mt-2"><?= $error ?></div>
            <?php endif; ?>

            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                Register
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-sm">
                Already have an account? <a href="login.php" class="font-medium text-green-600 hover:text-green-500">Login here</a>
            </p>
        </div>
    </div>
</body>
</html>