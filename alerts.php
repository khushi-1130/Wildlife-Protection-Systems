<?php
// Include any required files, if necessary
include('functions.php'); // Add this line if you are using a translation or helper function.
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Active Alerts</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
    }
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
    @keyframes fadeSlideUp {
      0% {
        opacity: 0;
        transform: translateY(20px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .alert-box {
      border-left-width: 4px;
      padding: 1.5rem;
      border-radius: 0.75rem;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
      animation: pulseGlow 3s infinite;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .alert-box:hover {
      transform: scale(1.05);
      box-shadow: 0 12px 30px rgba(34, 197, 94, 1);
    }
    .animated-text {
      opacity: 0;
      animation: fadeSlideUp 1s ease forwards;
    }
    .animated-text-delay-1 {
      animation-delay: 0.3s;
    }
    .animated-text-delay-2 {
      animation-delay: 0.6s;
    }
    .animated-text-delay-3 {
      animation-delay: 0.9s;
    }
  </style>
  <style>
    .colorful-box {
      background: linear-gradient(135deg, #6EE7B7, #3B82F6);
      border-radius: 1rem;
      box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
      padding: 1.5rem;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .colorful-box:hover {
      transform: scale(1.05);
      box-shadow: 0 12px 30px rgba(59, 130, 246, 0.7);
    }
  </style>
</head>
<body class="relative min-h-screen">
   <!-- Background Image Layer -->
   <div class="absolute inset-0 z-0">
    <img src="images/alertback.jpg" alt="Background" class="w-full h-full object-cover opacity-60" />
  </div>
<?php include('navbar.php'); ?>
    <div class="max-w-7xl mx-auto px-4 py-12">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">Active Alerts</h1>

      <div class="grid gap-6">
        <!-- Fire Alert Section -->
        <div class="alert-box bg-red-800 border-red-900">
          <div class="flex items-start">
            <i class="fas fa-exclamation-triangle h-6 w-6 text-white mr-4"></i>
            <div>
              <h2 class="text-xl font-semibold text-white animated-text animated-text-delay-1">Fire Alert: Bandipur National Park</h2>
              <p class="text-white font-semibold mt-2 animated-text animated-text-delay-2">Satellite detection shows potential fire activity in sector B-7. Response team dispatched.</p>
              <div class="mt-4 text-sm text-white font-semibold animated-text animated-text-delay-3">Detected: 2 hours ago</div>
            </div>
          </div>
        </div>

        <!-- Wildlife Movement Section -->
        <div class="alert-box bg-yellow-700 border-yellow-800">
          <div class="flex items-start">
            <i class="fas fa-bell h-6 w-6 text-white mr-4"></i>
            <div>
              <h2 class="text-xl font-semibold text-white animated-text animated-text-delay-1">Wildlife Movement: Nagarhole</h2>
              <p class="text-white font-semibold mt-2 animated-text animated-text-delay-2">Elephant herd moving close to village perimeter. Local authorities notified.</p>
              <div class="mt-4 text-sm text-white font-semibold animated-text animated-text-delay-3">Updated: 30 minutes ago</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Activity Section -->
      <div class="mt-12">
        <h2 class="text-2xl font-semibold text-gray-1000 mb-6 animated-text animated-text-delay-1">Recent Activity</h2>
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
          <div class="divide-y divide-gray-200">
            <?php foreach([1, 2, 3] as $index): ?>
              <div class="p-6 hover:bg-gray-50 animated-text animated-text-delay-2 colorful-box">
                <div class="flex items-center justify-between">
                  <div>
                  <h3 class="text-lg font-medium text-gray-900">Routine Patrol Report</h3>
                  <p class="mt-1 text-gray-900 font-semibold">No unusual activity detected in sector A-3</p>
                  </div>
                  <span class="text-sm text-gray-700 font-semibold">3 hours ago</span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
