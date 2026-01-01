<?php
session_start();
include 'conn.php';

// Make sure ID is set and valid
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Prepare and execute the deletion
    $stmt = $conn->prepare("DELETE FROM teacher_login WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: teacher-login.php?deleted=1");
        exit();
    } else {
        echo "<div class='alert alert-danger'>❌ Error deleting account: " . $stmt->error . "</div>";
    }

    $stmt->close();
} else {
    echo "<div class='alert alert-warning'>⚠️ Invalid request.</div>";
}
?>
