**create_كتب.php**

<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

require_once '../backend/config.php';

$mod_slug = 'كتب';
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة كتاب جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .bg-slate-900 {
            background-color: #1a1a1a;
        }
        .text-indigo-500 {
            color: #6b5f7e;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="max-w-md mx-auto p-4 mt-4 bg-white rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-4">إضافة كتاب جديد</h2>
        <form id="create-book-form">
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium mb-2">عنوان الكتاب</label>
                <input type="text" id="title" name="title" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-300 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="عنوان الكتاب">
            </div>
            <div class="mb-4">
                <label for="author" class="block text-sm font-medium mb-2">مؤلف الكتاب</label>
                <input type="text" id="author" name="author" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-300 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="مؤلف الكتاب">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium mb-2">وصف الكتاب</label>
                <textarea id="description" name="description" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-300 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="وصف الكتاب"></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة كتاب</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-book-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: '../backend/كتب.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_<?= $mod_slug ?>.php';
                        } else {
                            alert('Error adding book');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**كتب.php (backend)**

<?php
require_once '../backend/config.php';

if (isset($_POST['title']) && isset($_POST['author']) && isset($_POST['description'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $description = $_POST['description'];

    $query = "INSERT INTO books (title, author, description) VALUES ('$title', '$author', '$description')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo 'success';
    } else {
        echo 'Error adding book';
    }
}
?>