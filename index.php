<?php
session_start();

// Include the functions file
include('functions.php');

// Default language (if no session or language is set)
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';  // Default language is English
}

// Change language based on user selection
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Karnataka Wildlife</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet"> <!-- For icons -->
</head>
<body class="bg-gray-50">

<!-- Include the Navbar -->
<?php include('navbar.php'); ?>

<!-- Hero Section -->
<div class="relative min-h-screen flex items-center justify-center overflow-hidden">

    <!-- Background Video -->
    <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover z-0">
        <source src="videos\landing.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-black opacity-0 z-10"></div>
    
    <div class="absolute top-4 right-4 md:right-8 bg-red-600/90 backdrop-blur-sm text-white px-6 py-4 rounded-lg shadow-xl max-w-xs">
        <div class="flex items-center gap-2 mb-2">
            <i class="fas fa-exclamation-triangle h-5 w-5"></i>
        </div>
        <p class="text-sm"></p>
    </div>

    <!-- Removed the "1000+ Animals Protected" div block here -->

    <div class="text-center text-white max-w-4xl px-4">
        <h1 class="text-4xl md:text-6xl font-bold mb-6">
            Protect Wildlife. Preserve Forests. Empower Citizens.
        </h1>
        <p class="text-xl mb-8 text-gray-200">
            Using AI, smart sensors, and community support to safeguard Karnataka's forests.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <button class="bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                Report Incident
            </button>
            <button class="bg-green-700 hover:bg-green-800 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                Explore Wildlife
            </button>
        </div>
    </div>
</div>

<!-- Project Values Section -->
<div class="py-20 bg-cream-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-green-900">
            We Are Different in Every Way
        </h2>
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Technology in Action -->
            <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow">
                <i class="fas fa-camera h-12 w-12 text-green-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Technology in Action</h3>
                <p class="text-gray-600">
                    Advanced AI cameras and satellite monitoring systems provide 24/7 forest surveillance
                    and early fire detection capabilities.
                </p>
            </div>

            <!-- Community Powered -->
            <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow">
                <i class="fas fa-users h-12 w-12 text-green-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Community Powered</h3>
                <p class="text-gray-600">
                    Engaged citizens contribute to wildlife protection through our website,
                    reporting sightings and potential threats.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Monitoring Features Section -->
<div class="py-20 bg-green-900 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-12">
            Live Forest Intelligence System
        </h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature Cards -->
             <a href="https://forest.karnataka.gov.in/1/home/en">
             <div class="bg-green-800 p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow border border-green-700 mb-6 mr-6">
                <i class="fas fa-exclamation-triangle h-8 w-8 text-red-400 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Satellite Fire Detection</h3>
                <p class="text-gray-300">Real-time monitoring and early warning system for forest fires</p>
            </div>
             </a>
            
            <a href="camera.html">
            <div class="bg-green-800 p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow border border-green-700 ml-6">
                <i class="fas fa-camera h-8 w-8 text-purple-400 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">AI Camera Network</h3>
                <p class="text-gray-300">Smart cameras with species recognition capabilities</p>
            </div>
            </a>
        </div>
    </div>
</div>

<!-- Public Engagement Section -->
<div class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-green-900">
            How You Can Help
        </h2>
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Report Sightings -->
            <div class="bg-green-50 p-8 rounded-xl shadow-md hover:shadow-lg transition-shadow">
                <i class="fas fa-map-pin h-12 w-12 text-green-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Report Wildlife Sightings</h3>
                <p class="text-gray-600">Help track and protect wildlife by reporting sightings.</p>
                <a href="report.php" class="mt-4 text-green-600 font-medium hover:text-green-700 inline-block">
                    Learn More →
                </a>
            </div>

            <!-- Donate for Animal Care -->
            <div class="bg-green-50 p-8 rounded-xl shadow-md hover:shadow-lg transition-shadow">
                <i class="fas fa-heart h-12 w-12 text-green-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Donate for Animal Care</h3>
                <p class="text-gray-600">Support wildlife rehabilitation and forest conservation efforts.</p>
                <a href="donate.php" class="mt-4 text-green-600 font-medium hover:text-green-700 inline-block">
                    Donate Now →
                </a>
            </div>

            <!-- Join Tree Plantation -->
            <div class="bg-green-50 p-8 rounded-xl shadow-md hover:shadow-lg transition-shadow">
                <i class="fas fa-leaf h-12 w-12 text-green-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Join Tree Plantation</h3>
                <p class="text-gray-600">Participate in our regular tree plantation drives and forest restoration events.</p>
                <a href="donate.php" class="mt-4 text-green-600 font-medium hover:text-green-700 inline-block">
                    Register →
                </a>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="py-20 bg-green-900 text-white">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-8">Ready to Make an Impact?</h2>
        <p class="text-xl mb-8 text-gray-200">Join our community of wildlife protectors today.</p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <button class="bg-white text-green-900 px-8 py-3 rounded-lg font-medium hover:bg-gray-100 transition-colors">
                Get Started
            </button>
            <button class="bg-green-700 text-white px-8 py-3 rounded-lg font-medium hover:bg-green-800 transition-colors">
                Learn More
            </button>
        </div>
    </div>
</div>

</body>
</html>
