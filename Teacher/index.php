<?php
session_start();
if ($_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit;
}
?>


<?php
include 'header.php';
include 'conn.php';

// ✅ Handle form submission (if needed, you can remove this block for view-only)
if (isset($_POST['add_announcement'])) {
    $content = mysqli_real_escape_string($conn, $_POST['announcement']);
    $query = "INSERT INTO announcements (content) VALUES ('$content')";
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert alert-success'>✅ Announcement posted</div>";
    } else {
        echo "<div class='alert alert-danger'>❌ Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12 col-sm-11 col-md-10 col-lg-8 px-3 px-sm-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title mb-3">📢 Announcements</h4>
                    <hr class="my-3">

                    <h5 class="mb-3">Recent Posts</h5>
                    <ul class="list-group">
                        <?php
                        $result = mysqli_query($conn, "SELECT * FROM announcements ORDER BY created_at DESC");
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<li class="list-group-item">';
                                echo '<div class="d-flex flex-column flex-md-row justify-content-between">';
                                echo '<div>' . htmlentities($row['content']) . '</div>';
                                echo '<small class="text-muted mt-2 mt-md-0">' . date('d M Y, h:i A', strtotime($row['created_at'])) . '</small>';
                                echo '</div></li>';
                            }
                        } else {
                            echo "<li class='list-group-item text-muted'>No announcements yet.</li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
