<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Wildlife Protection System</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="flex flex-col">
<?php include('navbar.php'); ?>
  <!-- Hero Section -->
  <div class="relative min-h-screen flex items-center justify-center"
    style="background-image: linear-gradient(rgba(0, 40, 0, 0.7), rgba(0, 40, 0, 0.8)), url('https://images.unsplash.com/photo-1599940824399-b87987ceb72a?ixlib=rb-1.2.1&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;">

    <div class="absolute top-4 right-4 md:right-8 bg-red-600/90 backdrop-blur-sm text-white px-6 py-4 rounded-lg shadow-xl max-w-xs">
      <div class="flex items-center gap-2 mb-2">
        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
        <h3 class="font-semibold">Live Fire Alert: Bandipur Forest</h3>
      </div>
      <p class="text-sm">Detected via satellite. Officials alerted.</p>
    </div>

    <div class="absolute top-4 left-4 md:left-8 bg-green-700/90 backdrop-blur-sm text-white px-4 py-2 rounded-full shadow-lg">
      <div class="flex items-center gap-2">
        <i data-lucide="shield" class="w-4 h-4"></i>
        <span class="text-sm font-medium">1000+ Animals Protected</span>
      </div>
    </div>

    <div class="text-center text-white max-w-4xl px-4">
      <h1 class="text-4xl md:text-6xl font-bold mb-6">
        Protect Wildlife. Preserve Forests. Empower Citizens.
      </h1>
      <p class="text-xl mb-8 text-gray-200">
        Using AI, smart sensors, and community support to safeguard Karnataka's forests.
      </p>
      <div class="flex flex-col sm:flex-row justify-center gap-4">
        <button class="bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">Report Incident</button>
        <button class="bg-green-700 hover:bg-green-800 text-white px-8 py-3 rounded-lg font-medium transition-colors">Explore Wildlife</button>
      </div>
    </div>
  </div>

  <!-- Sections Below... (copy same layout and adjust icons) -->
  <!-- You can break this into PHP includes like `include 'features.php';` if needed -->

  <!-- Load Lucide Icons -->
  <script>
    lucide.createIcons();
  </script>
</body>
</html>
