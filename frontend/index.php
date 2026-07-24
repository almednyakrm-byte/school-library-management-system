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
    <title>نظام إدارة المكتبة المدرسية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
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
        <h1 class="text-3xl text-indigo-500">نظام إدارة المكتبة المدرسية</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
    </div>
    <div class="flex justify-center items-center p-4 bg-slate-900">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl text-indigo-500">مرحباً</h2>
            <p class="text-lg text-gray-200">إدارة المكتبة المدرسية</p>
        </div>
    </div>
    <div class="flex justify-center items-center p-4 bg-slate-900">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl text-indigo-500">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    <h3 class="text-lg">عدد الكتب</h3>
                    <p id="book-count" class="text-lg text-gray-200"></p>
                </div>
                <div class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    <h3 class="text-lg">عدد الطلاب</h3>
                    <p id="student-count" class="text-lg text-gray-200"></p>
                </div>
                <div class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    <h3 class="text-lg">عدد الإعارات</h3>
                    <p id="borrow-count" class="text-lg text-gray-200"></p>
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-center items-center p-4 bg-slate-900">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl text-indigo-500">روابط سريعة</h2>
            <ul class="list-none p-0 m-0">
                <li class="mb-2">
                    <a href="books.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">كتب</a>
                </li>
                <li class="mb-2">
                    <a href="students.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">طلاب</a>
                </li>
                <li class="mb-2">
                    <a href="admins.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">أدمن</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('book-count').innerHTML = data.bookCount;
                document.getElementById('student-count').innerHTML = data.studentCount;
                document.getElementById('borrow-count').innerHTML = data.borrowCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


Note: This code assumes that you have a backend API set up to fetch the stats data. The API endpoint is assumed to be `/api/stats` and it returns a JSON response with the stats data. You will need to replace this with your actual API endpoint and data structure.