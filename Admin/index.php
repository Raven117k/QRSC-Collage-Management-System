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

$departments = [];
$result = $conn->query("SELECT * FROM departments ORDER BY id DESC");
while ($row = $result->fetch_assoc()) {
    $departments[] = $row;
}
?>
<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">Department deleted successfully✅.</div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card w-100">
            <div class="card-body">
                <h4 class="card-title mb-3">Announcements📢 </h4>

                <!-- Add Announcement Form -->
                <form method="POST">
                    <div class="input-group mb-3">
                        <textarea name="announcement" class="form-control" placeholder="Type announcement..."
                            required></textarea>
                        <button type="submit" name="add_announcement" class="btn btn-success">Post</button>
                    </div>
                </form>

                <!-- Process Insert/Delete -->
                <?php
                // Insert
                if (isset($_POST['add_announcement']) && !empty($_POST['announcement'])) {
                    $announcement = trim($_POST['announcement']);
                    $stmt = $conn->prepare("INSERT INTO announcements (content) VALUES (?)");
                    $stmt->bind_param("s", $announcement);
                    $stmt->execute();
                    $stmt->close();
                    echo '<div class="alert alert-success">✅ Announcement posted.</div>';
                }

                // Delete
                if (isset($_GET['delete_announcement'])) {
                    $deleteId = intval($_GET['delete_announcement']);
                    $conn->query("DELETE FROM announcements WHERE id = $deleteId");
                    echo '<div class="alert alert-danger">🗑️ Announcement deleted.</div>';
                }
                ?>

                <!-- Show Announcements -->
                <div class="announcement-list mt-3">
                    <?php
                    $result = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
                    if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):
                            ?>
                            <div class="alert alert-primary d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <?= htmlspecialchars($row['content']) ?>
                                    <br><small
                                        class="text-muted"><?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></small>
                                </div>
                                <a href="?delete_announcement=<?= $row['id'] ?>"
                                    onclick="return confirm('Delete this announcement?')"
                                    class="btn btn-sm btn-outline-danger ms-3">
                                    <i class="ti ti-trash"></i>
                                </a>
                            </div>
                        <?php endwhile; else: ?>
                        <p class="text-muted">No announcements yet.</p>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card overflow-hidden">
            <div class="card-body pb-0">
                <div class="d-flex align-items-start">
                    <div>
                        <h4 class="card-title">Available Departments</h4>
                    </div>
                    <div class="ms-auto">
                        <div class="dropdown">
                            <a href="javascript:void(0)" class="text-muted" id="year1-dropdown"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-dots fs-7"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="year1-dropdown">
                                <li>
                                    <a class="dropdown-item" href="add-department.php">Add new Department</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <?php
                // Badge icons/colors to cycle through
                $icons = ['ti ti-shopping-cart', 'ti ti-star', 'ti ti-message-dots', 'ti ti-diamond'];
                $colors = ['btn-primary', 'btn-warning', 'btn-success', 'btn-secondary'];
                $i = 0;

                foreach ($departments as $dept):
                    $icon = $icons[$i % count($icons)];
                    $color = $colors[$i % count($colors)];
                    $i++;
                    ?>
                    <div class="py-3 d-flex align-items-center">
                        <span class="btn <?= $color ?> rounded-circle round-48 hstack justify-content-center">
                            <i class="<?= $icon ?> fs-6"></i>
                        </span>
                        <div class="ms-3">
                            <h5 class="mb-0 fw-bolder fs-4"><?= htmlspecialchars($dept['name']) ?></h5>
                        </div>
                        <div class="ms-auto">
                            <a href="delete-department.php?id=<?= $dept['id'] ?>" class="text-danger">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>