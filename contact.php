<?php
session_start();
include('config.php');

$success_message = '';
$error_message = '';

if (isset($_GET['success'])) {
    $success_message = "Your message has been sent successfully!";
} else if (isset($_GET['error'])) {
    $error_message = "There was an error sending your message. Please try again.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact Us</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
<?php 
$navbar_black = true;
include('navbar.php'); 
?>

<div class="pt-16 min-h-screen bg-white custom-box" style="background-image: url('images/connn.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <div class="max-w-7xl mx-auto px-4 py-12">
        <?php if ($success_message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <h1 class="text-4xl font-bold text-green-900 mb-8">Contact Us</h1>

        <div class="grid md:grid-cols-2 gap-12">
            <!-- Contact Form Section -->
            <div class="p-8 rounded-xl shadow-lg" style="background: linear-gradient(135deg,rgb(13, 170, 68),rgb(22, 249, 109));">
                <h2 class="text-2xl font-semibold mb-6 text-white">Get in Touch</h2>
                <form action="process_contact.php" method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                        <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-md" placeholder="Your name">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-md" placeholder="your@email.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                        <textarea name="message" rows="4" required class="w-full px-4 py-2 border border-gray-300 rounded-md" placeholder="Your message"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700">
                        Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Information Section -->
            <div>
                <div class="p-8 rounded-xl shadow-lg mb-8" style="background: linear-gradient(135deg,rgb(59, 246, 159),rgb(16, 176, 93));">
                    <h2 class="text-2xl font-semibold mb-6 text-white">Contact Information</h2>
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <i class="fas fa-phone h-6 w-6 text-white mr-4"></i>
                            <div>
                                <h3 class="font-medium text-white">Emergency Hotline</h3>
                                <p class="text-white">
                                    <span class="phone-number">8217887156</span>
                                    <span class="phone-number">7019717377</span>
                                    <span class="phone-number">7019545261</span>
                                </p>
                                <style>
                                    .phone-number {
                                        margin-right: 2rem;
                                        display: inline-block;
                                    }
                                </style>
                                <p class="text-white text-sm">Available 24/7 for wildlife emergencies</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-envelope h-6 w-6 text-white mr-4"></i>
                            <div>
                                <h3 class="font-medium text-white">Email</h3>
                                <p class="text-white">karnatakawildlife@gmail.com</p>
                                <p class="text-white text-sm">We'll respond within 24 hours</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-map-pin h-6 w-6 text-white mr-4"></i>
                            <div>
                                <h3 class="font-medium text-white">Head Office</h3>
                                <p class="text-white">
                                    AYESHA BANU<br><br>
                                    THANUSHREE<br><br>
                                    KHUSHI CG
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
</div>
<style>
@keyframes pulseGlow {
  0% {
    box-shadow: 0 0 5px 2px rgba(34, 197, 94, 0.5);
  }
  50% {
    box-shadow: 0 0 15px 5px rgba(34, 197, 94, 1);
  }
  100% {
    box-shadow: 0 0 5px 2px rgba(34, 197, 94, 0.5);
  }
}
.custom-box {
  background-color: rgba(17, 34, 17, 0.9); /* Dark green with transparency */
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  animation: pulseGlow 3s infinite;
}
.custom-box:hover {
  transform: scale(1.05);
  box-shadow: 0 12px 30px rgba(34, 197, 94, 1);
}
</style>


</body>
</html>
