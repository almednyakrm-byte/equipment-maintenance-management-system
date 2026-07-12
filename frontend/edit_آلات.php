**edit_آلات.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/آلات.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data exists
if (empty($data)) {
    echo 'Error: Record not found.';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit آلات';
$mod_slug = 'آلات';

// Include header and navigation
include 'header.php';
?>

<!-- Page content -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-8">
    <h1 class="text-3xl font-bold mb-4 text-slate-900"><?= $page_title ?></h1>

    <!-- Form -->
    <form id="edit-form" class="bg-white rounded shadow-md p-4">
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-slate-700">Name:</label>
            <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-slate-700 bg-slate-100 rounded" value="<?= $data['name'] ?>">
        </div>

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-slate-700">Description:</label>
            <textarea id="description" name="description" class="block w-full p-2 mt-1 text-sm text-slate-700 bg-slate-100 rounded" rows="4"><?= $data['description'] ?></textarea>
        </div>

        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Update</button>
    </form>
</div>

<!-- JavaScript -->
<script>
    // Fetch existing record details via GET
    fetch('../backend/آلات.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-form').addEventListener('submit', function(event) {
        event.preventDefault();

        // Get form data
        const formData = new FormData(this);

        // Send AJAX PUT request
        fetch('../backend/آلات.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to list page
                    window.location.href = 'list_<?= $mod_slug ?>.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<!-- Include footer -->
<?php include 'footer.php'; ?>


**backend/آلات.php**

<?php
// Check if ID exists
if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'ID not found.']);
    exit;
}

// Get ID
$id = $_GET['id'];

// Check if user is authorized
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] !== $id) {
    echo json_encode(['error' => 'Unauthorized.']);
    exit;
}

// Get existing record details
$query = 'SELECT * FROM آلات WHERE id = ?';
$stmt = $pdo->prepare($query);
$stmt->execute([$id]);
$data = $stmt->fetch();

// Check if data exists
if (empty($data)) {
    echo json_encode(['error' => 'Record not found.']);
    exit;
}

// Update record
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    $name = $_POST['name'];
    $description = $_POST['description'];

    $query = 'UPDATE آلات SET name = ?, description = ? WHERE id = ?';
    $stmt = $pdo->prepare($query);
    $stmt->execute([$name, $description, $id]);

    echo json_encode(['success' => true]);
} else {
    echo json_encode($data);
}