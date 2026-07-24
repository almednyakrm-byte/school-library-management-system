**list_أدمن.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أدمن</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .header {
            background-color: #2d3748;
            color: #fff;
            padding: 1rem;
            text-align: center;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table th {
            background-color: #2d3748;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>أدمن</h1>
        <a href="index.php" class="text-indigo-500">Back to Index</a>
        <span class="text-indigo-500">Logged in as: <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php" class="text-indigo-500">Logout</a>
    </div>
    <div class="container mx-auto p-4">
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_أدمن.php'">Add New Item</button>
        <input type="search" class="search-bar" id="search-input" placeholder="Search...">
        <table class="table">
            <thead>
                <tr>
                    <th>Column 1</th>
                    <th>Column 2</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <!-- Table data will be populated here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search-input');
        const tableBody = document.getElementById('table-body');

        searchInput.addEventListener('input', function() {
            const searchTerm = searchInput.value.toLowerCase();
            const tableRows = tableBody.children;
            for (let i = 0; i < tableRows.length; i++) {
                const row = tableRows[i];
                const cells = row.children;
                let match = false;
                for (let j = 0; j < cells.length; j++) {
                    const cell = cells[j];
                    if (cell.textContent.toLowerCase().includes(searchTerm)) {
                        match = true;
                        break;
                    }
                }
                if (match) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });

        const fetchUrl = '../backend/أدمن.php';
        const deleteUrl = '../backend/أدمن.php';

        async function fetchRecords() {
            try {
                const response = await fetch(fetchUrl, { method: 'GET' });
                const data = await response.json();
                const tableRows = document.createElement('tbody');
                data.forEach((record) => {
                    const row = document.createElement('tr');
                    const cell1 = document.createElement('td');
                    cell1.textContent = record.column1;
                    row.appendChild(cell1);
                    const cell2 = document.createElement('td');
                    cell2.textContent = record.column2;
                    row.appendChild(cell2);
                    const cell3 = document.createElement('td');
                    const editButton = document.createElement('button');
                    editButton.textContent = 'Edit';
                    editButton.onclick = () => location.href = `edit_أدمن.php?id=${record.id}`;
                    cell3.appendChild(editButton);
                    const deleteButton = document.createElement('button');
                    deleteButton.textContent = 'Delete';
                    deleteButton.onclick = async () => {
                        try {
                            const response = await fetch(deleteUrl, { method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id: record.id }) });
                            if (response.ok) {
                                tableRows.removeChild(row);
                            }
                        } catch (error) {
                            console.error(error);
                        }
                    };
                    cell3.appendChild(deleteButton);
                    row.appendChild(cell3);
                    tableRows.appendChild(row);
                });
                tableBody.appendChild(tableRows);
            } catch (error) {
                console.error(error);
            }
        }

        fetchRecords();
    </script>
</body>
</html>

This code uses the Fetch API to fetch records from the backend and populate the table. It also includes a search bar that filters the table data in real-time. The delete button makes an AJAX call to the backend to delete the record.