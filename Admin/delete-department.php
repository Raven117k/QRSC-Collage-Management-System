<?php
include 'conn.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Prepare delete statement to avoid SQL injection
    $stmt = $conn->prepare("DELETE FROM departments WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redirect with success message (optional)
        header("Location: index.php?deleted=1");
        exit;
    } else {
        echo "<div class='alert alert-danger'>❌ Error: " . $stmt->error . "</div>";
    }

    $stmt->close();
} else {
    echo "<div class='alert alert-warning'>⚠️ No ID specified to delete.</div>";
}
?>
