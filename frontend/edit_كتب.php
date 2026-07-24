**edit_كتب.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/كتب.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data is available
if (isset($data['error'])) {
    echo '<div class="alert alert-danger">' . $data['error'] . '</div>';
} else {
    // Populate form fields
    $title = $data['title'];
    $author = $data['author'];
    $publisher = $data['publisher'];
    $year = $data['year'];
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل كتاب</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 mt-6 bg-slate-100 rounded-lg shadow-md">
        <h1 class="text-3xl font-bold text-slate-900 mb-4">تعديل كتاب</h1>
        <form id="edit-book-form">
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-slate-700">عنوان الكتاب</label>
                <input type="text" id="title" name="title" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-slate-100 rounded-lg border border-slate-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $title ?>">
            </div>
            <div class="mb-4">
                <label for="author" class="block text-sm font-medium text-slate-700">مؤلف الكتاب</label>
                <input type="text" id="author" name="author" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-slate-100 rounded-lg border border-slate-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $author ?>">
            </div>
            <div class="mb-4">
                <label for="publisher" class="block text-sm font-medium text-slate-700">ناشر الكتاب</label>
                <input type="text" id="publisher" name="publisher" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-slate-100 rounded-lg border border-slate-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $publisher ?>">
            </div>
            <div class="mb-4">
                <label for="year" class="block text-sm font-medium text-slate-700">سنة النشر</label>
                <input type="number" id="year" name="year" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-slate-100 rounded-lg border border-slate-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $year ?>">
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">تعديل</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-book-form').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    type: 'PUT',
                    url: '../backend/كتب.php',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        if (data.success) {
                            window.location.href = 'list_كتب.php';
                        } else {
                            alert(data.error);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/كتب.php**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'ID is required']);
    exit;
}

// Get id
$id = $_GET['id'];

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    echo json_encode(['error' => 'Connection failed']);
    exit;
}

// Get existing record details
$sql = "SELECT * FROM كتب WHERE id = '$id'";
$result = $conn->query($sql);

// Check if record exists
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo json_encode(['error' => 'Record not found']);
}

// Close connection
$conn->close();
?>