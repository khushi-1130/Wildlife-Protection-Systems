<?php
include('config.php'); // Ensure this file contains your database connection

// Handle transaction verification
$thank_you_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['transaction_no'])) {
    $transaction_no = $_POST['transaction_no'];
    
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO donations (transaction_no, amount) VALUES (:transaction_no, :amount)");
    $stmt->bindParam(':transaction_no', $transaction_no);
    $stmt->bindParam(':amount', $_POST['amount']);
    
    if ($stmt->execute()) {
        $thank_you_message = "Thank you for your donation! Your transaction has been recorded.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Wildlife Conservation</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        @keyframes fadeSlideUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .colorful-box {
            background: linear-gradient(135deg, #6EE7B7,rgb(82, 88, 82));
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(116, 235, 132, 0.4);
            padding: 2rem;
            animation: fadeSlideUp 1s ease forwards;
        }
    </style>
</head>
<body class="bg-gradient-to-r from-green-600 to-green-900 min-h-screen">
    <?php include('navbar.php'); ?>

    <div class="max-w-7xl mx-auto px-4 py-12 pt-16">
        <?php if ($thank_you_message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                <span class="block sm:inline"><?php echo $thank_you_message; ?></span>
            </div>
        <?php endif; ?>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Why Donate Section -->
            <div class="colorful-box text-white">
                <h2 class="text-5xl font-semibold mb-8">Why Donate?</h2>
                <p class="mb-8 text-xl">
                    Your contribution helps us protect Karnataka's rich wildlife heritage and maintain crucial
                    conservation programs.
                </p>
                <div class="space-y-6 text-lg">
                    <div class="flex items-center">
                        <span class="mr-4 text-3xl">🛡️</span>
                        <span>Support wildlife protection initiatives</span>
                    </div>
                    <div class="flex items-center">
                        <span class="mr-4 text-3xl">🌳</span>
                        <span>Fund forest restoration projects</span>
                    </div>
                    <div class="flex items-center">
                        <span class="mr-4 text-3xl">👥</span>
                        <span>Enable community conservation programs</span>
                    </div>
                </div>
            </div>

            <!-- Donation Form Section -->
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-semibold mb-6 text-gray-800">Make a Donation</h2>
                
                <!-- QR Code Section -->
                <div class="mb-6 text-center">
                    <img src="img/qr.jpeg" alt="Donation QR Code" class="mx-auto max-w-[200px]">
                    <p class="text-sm text-gray-600 mt-2">Scan QR code to make payment</p>
                </div>

                <!-- Transaction Verification Form -->
                <form action="donate.php" method="post" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Amount (₹)</label>
                        <input
                            type="number"
                            name="amount"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-md"
                        >
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Transaction Number</label>
                        <input
                            type="text"
                            name="transaction_no"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-md"
                            placeholder="Enter your transaction number"
                        >
                    </div>
                    <button
                        type="submit"
                        class="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 transition-colors"
                    >
                        Verify Transaction
                    </button>
                </form>
            </div>
        </div>

        <!-- Impact Section -->
        <div class="mt-12 bg-white p-8 rounded-lg shadow-lg">
            <h2 class="text-2xl font-semibold mb-6 text-gray-800">Your Impact</h2>
            <div class="grid md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-green-600 mb-2">₹500</div>
                    <p class="text-gray-600">Provides one day of forest patrol supplies</p>
                </div>
                <div>
                    <div class="text-4xl font-bold text-green-600 mb-2">₹1000</div>
                    <p class="text-gray-600">Supports wildlife monitoring equipment</p>
                </div>
                <div>
                    <div class="text-4xl font-bold text-green-600 mb-2">₹2000</div>
                    <p class="text-gray-600">Funds community conservation training</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>