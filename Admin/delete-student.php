<?php
include 'conn.php'; // Include your DB connection

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $student_id = intval($_GET['id']);

    // Prepare and execute delete query
    $stmt = $conn->prepare("DELETE FROM student_info WHERE id = ?");
    $stmt->bind_param("i", $student_id);

    if ($stmt->execute()) {
        // Redirect to teacher list with success message
        header("Location: students.php?status=deleted");
        exit();
    } else {
        echo "<div class='alert alert-danger'>❌ Error deleting Student: " . $stmt->error . "</div>";
    }

    $stmt->close();
} else {
    echo "<div class='alert alert-warning'>⚠️ Invalid Student ID!</div>";
}
?>
