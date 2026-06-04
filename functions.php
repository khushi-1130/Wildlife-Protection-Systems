<?php
// Check if the translate function is already defined
if (!function_exists('translate')) {
    // Function to translate text based on the selected language
function translate($key) {
        $translations = [
            'en' => [
                'nav.about' => 'About',
                'nav.forests' => 'Forests',
                'nav.alerts' => 'Alerts',
                'nav.report' => 'Report',
                'nav.donate' => 'Donate',
                'nav.contact' => 'Contact',
            ],
            'kn' => [
                'nav.about' => 'ಅಧಿಕಾರ',
                'nav.forests' => 'ಕಾಡುಗಳು',
                'nav.alerts' => 'ಅಲೆರ್ಟ್ಸ್',
                'nav.report' => 'ರಿಪೋರ್ಸ',
                'nav.donate' => 'ದಾನ',
                'nav.contact' => 'ಸಂಪರ್ಕ',
            ],
            'hi' => [
                'nav.about' => 'के बारे में',
                'nav.forests' => 'जंगल',
                'nav.alerts' => 'चेतावनियाँ',
                'nav.report' => 'रिपोर्ट करें',
                'nav.donate' => 'दान करें',
                'nav.contact' => 'संपर्क करें',
            ],
        ];

        $lang = $_SESSION['lang'] ?? 'en';

        // Return the translation or the key if not found
        return $translations[$lang][$key] ?? $key;
    }
}
?>
