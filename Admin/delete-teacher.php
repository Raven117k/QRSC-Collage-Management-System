<?php
include 'conn.php'; // Include your DB connection

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $teacher_id = intval($_GET['id']);

    // Prepare and execute delete query
    $stmt = $conn->prepare("DELETE FROM teacher_info WHERE teacher_id = ?");
    $stmt->bind_param("i", $teacher_id);

    if ($stmt->execute()) {
        // Redirect to teacher list with success message
        header("Location: teachers.php?status=deleted");
        exit();
    } else {
        echo "<div class='alert alert-danger'>❌ Error deleting teacher: " . $stmt->error . "</div>";
    }

    $stmt->close();
} else {
    echo "<div class='alert alert-warning'>⚠️ Invalid teacher ID!</div>";
}
?>
