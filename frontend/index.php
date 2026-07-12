<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة نظام صيانة لآلات ومعدات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-slate-900">
        <h1 class="text-3xl text-white">نظام إدارة نظام صيانة لآلات ومعدات</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center p-4 bg-slate-900">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl text-white">مرحباً بكم</h2>
            <p class="text-gray-300">هذا هو مركز التحكم الرئيسي</p>
        </div>
    </div>
    <div class="flex justify-center items-center p-4 bg-slate-900">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl text-white">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg text-gray-600">آلات</h3>
                    <p class="text-3xl text-gray-900" id="equipment-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg text-gray-600">معدات</h3>
                    <p class="text-3xl text-gray-900" id="equipment-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg text-gray-600">مواد إصلاح</h3>
                    <p class="text-3xl text-gray-900" id="spare-parts-count"></p>
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-center items-center p-4 bg-slate-900">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl text-white">روابط سريعة</h2>
            <ul class="list-none p-0 m-0">
                <li class="py-2">
                    <a href="equipment.php" class="text-gray-300 hover:text-white">آلات</a>
                </li>
                <li class="py-2">
                    <a href="equipment.php" class="text-gray-300 hover:text-white">معدات</a>
                </li>
                <li class="py-2">
                    <a href="spare-parts.php" class="text-gray-300 hover:text-white">مواد إصلاح</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        // Fetch stats from backend API
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('equipment-count').innerText = data.equipmentCount;
                document.getElementById('spare-parts-count').innerText = data.sparePartsCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a basic layout with a glassmorphism card design. It also includes a session check to redirect to the login page if the user is not authenticated. The stats are fetched dynamically via a JavaScript API call to the backend.

Please note that you need to replace `/api/stats` with the actual URL of your backend API endpoint that returns the stats data.

Also, you need to create a `logout.php` file to handle the logout functionality.

You can customize the design and layout as per your requirements.