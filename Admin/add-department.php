<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
?>


<?php
include 'conn.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);

    if (!empty($name)) {
        // Check if department already exists (optional)
        $check = $conn->prepare("SELECT id FROM departments WHERE name = ?");
        $check->bind_param("s", $name);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo "<div class='alert alert-warning'>⚠️ Department already exists.</div>";
        } else {
            $stmt = $conn->prepare("INSERT INTO departments (name) VALUES (?)");
            $stmt->bind_param("s", $name);

            if ($stmt->execute()) {
                echo "<div class='alert alert-success'>✅ Department added successfully.</div>";
            } else {
                echo "<div class='alert alert-danger'>❌ Failed to add department: " . $stmt->error . "</div>";
            }

            $stmt->close();
        }

        $check->close();
    } else {
        echo "<div class='alert alert-danger'>Please enter a department name.</div>";
    }
}
?>

<div class="container py-4">
    <h2>Add New Department</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Department Name</label>
            <input type="text" name="name" class="form-control" placeholder="e.g., Computer Science" required>
        </div>
        <button class="btn btn-primary">Add Department</button>
    </form>
</div>

<?php include 'footer.php'; ?>
