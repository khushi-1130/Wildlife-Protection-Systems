<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Protected Forests</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
</head>
<body>
<?php include('navbar.php'); ?>
<!-- Background Image Layer -->
  <div class="fixed inset-0 z-0 min-h-screen">
    <img src="images/back.jpg" alt="Background" class="w-full h-full object-cover opacity-60" />
  </div>
  <div class="max-w-7xl mx-auto px-4 py-12 relative z-10">
    <h1 class="text-4xl font-bold text-green-900 mb-8">Protected Forests</h1>

    <?php
    $forests = [
      [
        "name" => "Bandipur National Park",
        "description" => "Home to elephants, tigers, and diverse flora",
        "area" => "874 sq km",
        "location" => "Chamarajanagar district",
        "image" => "https://images.unsplash.com/photo-1599940824399-b87987ceb72a?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=60"
      ],
      [
        "name" => "Nagarhole National Park",
        "description" => "Rich wildlife sanctuary with pristine forests",
        "area" => "643 sq km",
        "location" => "Kodagu district",
        "image" => "https://images.unsplash.com/photo-1469474968028-56623f02e42e?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=60"
      ],
      [
        "name" => "BR Hills Wildlife Sanctuary",
        "description" => "Unique ecosystem connecting Eastern and Western Ghats",
        "area" => "540 sq km",
        "location" => "Chamarajanagar district",
        "image" => "https://images.unsplash.com/photo-1441974231531-c6227db76b6e?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=60"
      ]
    ];
    ?>

    <div class="grid md:grid-cols-3 gap-8 mb-12">
      <?php foreach ($forests as $index => $forest): ?>
        <div class="custom-box text-white rounded-xl overflow-hidden transition-transform duration-300 hover:shadow-2xl hover:scale-105" style="animation: pulseGlow 3s infinite; animation-delay: <?php echo $index * 0.3; ?>s;">
          <div 
            class="h-48 bg-cover bg-center"
            style="background-image: url('<?php echo $forest['image']; ?>');"
          ></div>
          <div class="p-6">
<h2 class="text-3xl font-bold mb-4 animated-text animated-text-delay-1">
  <?php if ($forest['name'] === 'Bandipur National Park'): ?>
    <a href="https://en.wikipedia.org/wiki/Bandipur_National_Park" target="_blank" rel="noopener noreferrer" class="underline hover:text-green-300">
      <?php echo $forest['name']; ?>
    </a>
  <?php elseif ($forest['name'] === 'Nagarhole National Park'): ?>
    <a href="https://en.wikipedia.org/wiki/Nagarhole_National_Park" target="_blank" rel="noopener noreferrer" class="underline hover:text-green-300">
      <?php echo $forest['name']; ?>
    </a>
  <?php elseif ($forest['name'] === 'BR Hills Wildlife Sanctuary'): ?>
    <a href="https://en.wikipedia.org/wiki/Biligiriranga_Hills" target="_blank" rel="noopener noreferrer" class="underline hover:text-green-300">
      <?php echo $forest['name']; ?>
    </a>
  <?php else: ?>
    <?php echo $forest['name']; ?>
  <?php endif; ?>
</h2>
            <p class="text-white text-lg mb-6 animated-text animated-text-delay-2"><?php echo $forest['description']; ?></p>
            <div class="flex items-center text-white mb-3 animated-text animated-text-delay-3">
              <i class="fas fa-tree mr-2 text-green-400"></i>
              <span class="text-lg font-semibold"><?php echo $forest['area']; ?></span>
            </div>
            <div class="flex items-center text-white animated-text animated-text-delay-3">
              <i class="fas fa-map-marker-alt mr-2 text-red-400"></i>
              <span class="text-lg font-semibold"><?php echo $forest['location']; ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <a href="https://aranya.gov.in/aranyacms/(S(2yyeqht2unwy4uyuf35htvkf))/English/Forest.aspx" target="_blank" rel="noopener noreferrer" class="absolute bottom-6 left-1/2 transform -translate-x-1/2 bg-green-900 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-800 transition-colors z-10 shadow-lg">
      View More
    </a>
  </div>
</div>

</body>
