<?php
session_start();
include('config.php');

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = getConnection();

// Fetch all data from different tables
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
$contacts = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
$donations = $conn->query("SELECT * FROM donations ORDER BY created_at DESC")->fetchAll();
$crimes = $conn->query("SELECT * FROM forest_crimes ORDER BY created_at DESC")->fetchAll();
$sightings = $conn->query("SELECT * FROM animal_sightings ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <?php include('navbar.php'); ?>

    <div class="container mx-auto px-4 py-8 pt-20">
        <h1 class="text-3xl font-bold mb-8">Admin Dashboard</h1>

        <!-- Users Section -->
        <div class="mb-8 bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold mb-4">Users</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2">Name</th>
                            <th class="px-4 py-2">Email</th>
                            <th class="px-4 py-2">Role</th>
                            <th class="px-4 py-2">Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="border px-4 py-2"><?= htmlspecialchars($user['full_name']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($user['email']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($user['role']) ?></td>
                            <td class="border px-4 py-2"><?= $user['created_at'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Animal Sightings Section -->
        <div class="mb-8 bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold mb-4">Animal Sightings</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2">Name</th>
                            <th class="px-4 py-2">Location</th>
                            <th class="px-4 py-2">Animal</th>
                            <th class="px-4 py-2">Image</th>
                            <th class="px-4 py-2">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sightings as $sighting): ?>
                        <tr>
                            <td class="border px-4 py-2"><?= htmlspecialchars($sighting['name']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($sighting['location']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($sighting['animal']) ?></td>
                            <td class="border px-4 py-2">
                                <img src="<?= htmlspecialchars($sighting['image_path']) ?>" alt="Animal" class="w-20 h-20 object-cover">
                            </td>
                            <td class="border px-4 py-2"><?= $sighting['created_at'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Contact Messages Section -->
        <div class="mb-8 bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold mb-4">Contact Messages</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2">Name</th>
                            <th class="px-4 py-2">Email</th>
                            <th class="px-4 py-2">Message</th>
                            <th class="px-4 py-2">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contacts as $contact): ?>
                        <tr>
                            <td class="border px-4 py-2"><?= htmlspecialchars($contact['name']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($contact['email']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($contact['message']) ?></td>
                            <td class="border px-4 py-2"><?= $contact['created_at'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Donations Section -->
        <div class="mb-8 bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold mb-4">Donations</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2">Transaction No</th>
                            <th class="px-4 py-2">Amount</th>
                            <th class="px-4 py-2">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($donations as $donation): ?>
                        <tr>
                            <td class="border px-4 py-2"><?= htmlspecialchars($donation['transaction_no']) ?></td>
                            <td class="border px-4 py-2">₹<?= number_format($donation['amount'], 2) ?></td>
                            <td class="border px-4 py-2"><?= $donation['created_at'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Forest Crimes Section -->
        <div class="mb-8 bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold mb-4">Forest Crimes</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2">Type</th>
                            <th class="px-4 py-2">Location</th>
                            <th class="px-4 py-2">Description</th>
                            <th class="px-4 py-2">Reported By</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($crimes as $crime): ?>
                        <tr>
                            <td class="border px-4 py-2"><?= htmlspecialchars($crime['crime_type']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($crime['location']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($crime['description']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($crime['reported_by']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($crime['status']) ?></td>
                            <td class="border px-4 py-2"><?= $crime['created_at'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>