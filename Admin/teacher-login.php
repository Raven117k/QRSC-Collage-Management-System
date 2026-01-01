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

// Fetch teacher login info with their names from teacher_info
$query = "
    SELECT tl.id, tl.username, tl.account_status, 
       ti.first_name, ti.last_name, ti.profile_image
FROM teacher_login tl
JOIN teacher_info ti ON tl.teacher_id = ti.teacher_id
ORDER BY ti.first_name ASC, ti.last_name ASC

";

$result = $conn->query($query);
?>
<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">✅ Teacher login deleted successfully.</div>
<?php endif; ?>

<div class="container-fluid py-2 d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Add New Teacher-Account</h5>
    <a href="add-teacher-login.php" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="ti ti-user-plus"></i>
        Add Teacher Account
    </a>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Teacher Login Accounts:</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Profile</th>
                                <th>Teacher Name</th>
                                <th>Username</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php $i = 1;
                                while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td>
                                            <?php
                                            $imgPath = !empty($row['profile_image']) && file_exists($row['profile_image'])
                                                ? $row['profile_image']
                                                : 'assets/images/default-profile.png';
                                            ?>
                                            <img src="<?= htmlspecialchars($imgPath) ?>" alt="Profile" width="50" height="50"
                                                class="rounded-circle">
                                        </td>
                                        <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
                                        <td><?= htmlspecialchars($row['username']) ?></td>
                                        <td>
                                            <span
                                                class="badge bg-<?= $row['account_status'] === 'active' ? 'success' : 'secondary' ?>">
                                                <?= ucfirst($row['account_status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="update-teacher-login.php?id=<?= $row['id'] ?>"
                                                class="btn btn-sm btn-warning">Edit</a>
                                            <a href="delete-teacher-login.php?id=<?= $row['id'] ?>"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Delete this login?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No teacher accounts found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



<?php
include 'footer.php';
?>