**create_طلاب.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header
include_once 'header.php';

// Include navigation
include_once 'navigation.php';

// Include form
include_once 'create_طلاب_form.php';

// Include footer
include_once 'footer.php';
?>


**create_طلاب_form.php**

<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h2 class="text-2xl font-bold text-slate-900 mb-4">إضافة طالب جديد</h2>
    <form id="create-student-form" class="space-y-6">
        <div class="grid grid-cols-1 gap-6">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-900">اسم الطالب</label>
                <input type="text" id="name" name="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-slate-900">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-slate-900">رقم الهاتف</label>
                <input type="tel" id="phone" name="phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            </div>
            <div>
                <label for="address" class="block text-sm font-medium text-slate-900">العنوان</label>
                <textarea id="address" name="address" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
            </div>
        </div>
        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-500 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">إضافة</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#create-student-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/طلاب.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_طلاب.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>


**header.php**

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة طلاب</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <header class="bg-slate-900 py-4">
        <nav class="container mx-auto flex justify-between items-center">
            <a href="#" class="text-lg font-bold text-white">إدارة طلاب</a>
            <ul class="flex items-center space-x-4">
                <li><a href="#" class="text-sm text-white hover:text-indigo-500">الرئيسية</a></li>
                <li><a href="#" class="text-sm text-white hover:text-indigo-500">الطلاب</a></li>
                <li><a href="#" class="text-sm text-white hover:text-indigo-500">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>
    <?php include $content; ?>
</body>
</html>


**footer.php**

<footer class="bg-slate-900 py-4">
    <div class="container mx-auto text-center text-sm text-white">
        &copy; 2023 إدارة طلاب
    </div>
</footer>


**navigation.php**

<nav class="bg-slate-900 py-4">
    <div class="container mx-auto">
        <ul class="flex items-center space-x-4">
            <li><a href="#" class="text-sm text-white hover:text-indigo-500">الرئيسية</a></li>
            <li><a href="#" class="text-sm text-white hover:text-indigo-500">الطلاب</a></li>
            <li><a href="#" class="text-sm text-white hover:text-indigo-500">تسجيل الخروج</a></li>
        </ul>
    </div>
</nav>