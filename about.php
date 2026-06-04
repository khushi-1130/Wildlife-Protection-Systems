<?php
// Include any required files
include('functions.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    @keyframes fadeInUp {
      0% {
        opacity: 0;
        transform: translateY(20px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .fade-in-up {
      animation: fadeInUp 1s ease forwards;
    }
  </style>
</head>
<body class="relative bg-gray-50">
<?php include('navbar.php'); ?>

  <!-- Background Image Layer -->
  <div class="absolute inset-0 z-0">
    <img src="videos/aboutimg.jpg" alt="Background" class="w-full h-full object-cover opacity-90" />
  </div>

  <!-- Content Layer -->
  <div class="relative z-10 pt-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 py-12">
      <h1 class="text-5xl font-bold text-gray-900 mb-8 fade-in-up" style="animation-delay: 0.2s;">About Us</h1>

      <div class="grid md:grid-cols-2 gap-8 mb-12">
        <div class="bg-green-200 text-gray-900 p-8 rounded-xl shadow-lg fade-in-up transform transition-transform duration-300 hover:scale-105" style="animation-delay: 0.4s;">
          <i class="fas fa-shield-alt h-12 w-12 text-green-700 mb-4"></i>
          <h2 class="text-3xl font-semibold mb-4">Our Mission</h2>
          <p class="text-lg">
            We are dedicated to protecting Karnataka's rich wildlife heritage through innovative technology
            and community engagement. Our platform combines cutting-edge AI surveillance with citizen
            participation to create a comprehensive wildlife protection system.
          </p>
        </div>

        <div class="bg-green-200 text-gray-900 p-8 rounded-xl shadow-lg fade-in-up transform transition-transform duration-300 hover:scale-105" style="animation-delay: 0.6s;">
          <i class="fas fa-users h-12 w-12 text-green-700 mb-4"></i>
          <h2 class="text-3xl font-semibold mb-4">Our Team</h2>
          <p class="text-lg">
            Our team consists of wildlife experts, technology specialists, and dedicated conservationists
            working together to safeguard Karnataka's forests and their inhabitants.
          </p>
        </div>
      </div>

      <div class="bg-green-200 text-gray-900 p-8 rounded-xl shadow-lg mb-12 fade-in-up transform transition-transform duration-300 hover:scale-105" style="animation-delay: 0.8s;">
        <h2 class="text-3xl font-semibold mb-4">Our Impact</h2>
        <div class="grid md:grid-cols-3 gap-8">
          <div class="text-center">
            <div class="text-5xl font-bold mb-2">1000+</div>
            <div>Animals Protected</div>
          </div>
          <div class="text-center">
            <div class="text-5xl font-bold mb-2">50+</div>
            <div>Forest Areas Monitored</div>
          </div>
          <div class="text-center">
            <div class="text-5xl font-bold mb-2">5000+</div>
            <div>Community Members</div>
          </div>
        </div>
      </div>

    
      <div class="bg-green-200 text-gray-900 p-8 rounded-xl shadow-lg fade-in-up transform transition-transform duration-300 hover:scale-105" style="animation-delay: 1s;">
      <h2 class="text-3xl font-bold mb-4">Our Approach</h2>
       <p class="mb-4 font-bold text-lg">We utilize a multi-faceted approach to wildlife protection:</p>
      <ul class="list-disc list-inside mb-8 font-bold text-lg">
    <li>24/7 AI-powered surveillance systems</li>
    <li>Real-time satellite monitoring for fire detection</li>
    <li>Community engagement through website</li>
    <li>Rapid response teams for wildlife emergencies</li>
    <li>Educational programs for local communities</li>
  </ul>
</div>
    </div>
  </div>

</body>
</html>
