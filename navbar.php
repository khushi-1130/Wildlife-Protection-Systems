<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include('functions.php');
?>

<nav class="<?php echo isset($navbar_black) && $navbar_black ? 'bg-black text-white fixed w-full z-50' : 'bg-black/95 text-white fixed w-full z-50 backdrop-blur-sm'; ?>">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo and Brand -->
            <a href="index.php" class="flex items-center space-x-2">
                <img src="videos/logo.png" alt="Karnataka Wildlife Logo" class="h-8 w-8 object-contain filter brightness-50 grayscale" />
                <span class="font-bold text-xl" style="color: #fff;">Karnataka Wildlife</span>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="about.php" class="nav-link"><?php echo translate('nav.about'); ?></a>
                <a href="forests.php" class="nav-link"><?php echo translate('nav.forests'); ?></a>
                <a href="alerts.php" class="nav-link"><?php echo translate('nav.alerts'); ?></a>
                <a href="report.php" class="nav-link"><?php echo translate('nav.report'); ?></a>
                <a href="animal_rescue.php" class="nav-link font-semibold text-yellow-300">Animal Rescue</a>
                <a href="donate.php" class="nav-link"><?php echo translate('nav.donate'); ?></a>
                <a href="contact.php" class="nav-link"><?php echo translate('nav.contact'); ?></a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="relative group">
                        <button class="w-10 h-10 rounded-full bg-green-600 flex items-center justify-center">
                            <span class="text-white font-semibold"><?php echo substr($_SESSION['email'], 0, 1); ?></span>
                        </button>
<div id="profileDropdown" class="absolute right-0 w-48 mt-2 py-2 bg-white rounded-lg shadow-xl hidden">
                            <a href="logout.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="nav-link">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<style>
    .nav-link {
        color: white;
        transition: background-color 0.3s ease, color 0.3s ease;
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        text-decoration: none;
    }
    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }
    .nav-link.active {
        background-color: #111;
        color: #fff;
        box-shadow: 0 0 8px 2px rgba(0, 0, 0, 0.7);
        transition: background-color 0.5s ease, box-shadow 0.5s ease;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const profileButton = document.querySelector('.relative.group > button');
    const dropdown = document.getElementById('profileDropdown');

    profileButton.addEventListener('click', function(event) {
        event.stopPropagation();
        dropdown.classList.toggle('hidden');
    });

    document.addEventListener('click', function() {
        if (!dropdown.classList.contains('hidden')) {
            dropdown.classList.add('hidden');
        }
    });
});
</script>
