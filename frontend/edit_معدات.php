**edit_معدات.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get the ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/معدات.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Set form fields
$equipment_name = $data['equipment_name'];
$equipment_type = $data['equipment_type'];
$equipment_description = $data['equipment_description'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Equipment</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Edit Equipment</h2>
        <form id="edit-equipment-form">
            <div class="mb-4">
                <label for="equipment_name" class="block text-sm font-medium text-slate-900">Equipment Name:</label>
                <input type="text" id="equipment_name" name="equipment_name" class="block w-full p-2 mt-1 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" value="<?= $equipment_name ?>">
            </div>
            <div class="mb-4">
                <label for="equipment_type" class="block text-sm font-medium text-slate-900">Equipment Type:</label>
                <input type="text" id="equipment_type" name="equipment_type" class="block w-full p-2 mt-1 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" value="<?= $equipment_type ?>">
            </div>
            <div class="mb-4">
                <label for="equipment_description" class="block text-sm font-medium text-slate-900">Equipment Description:</label>
                <textarea id="equipment_description" name="equipment_description" class="block w-full p-2 mt-1 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" rows="4"><?= $equipment_description ?></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Update Equipment</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-equipment-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/معدات.php',
                    data: formData,
                    success: function(data) {
                        if (data.status === 'success') {
                            window.location.href = 'list_معدات.php';
                        } else {
                            alert('Error updating equipment');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/معدات.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get the ID from URL
$id = $_GET['id'];

// Fetch existing record details from database
// Replace with your actual database query
$data = array(
    'equipment_name' => 'Equipment Name',
    'equipment_type' => 'Equipment Type',
    'equipment_description' => 'Equipment Description'
);

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($data);