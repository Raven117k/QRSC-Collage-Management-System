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

// Redirect if no ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: teacher-logins.php");
    exit();
}

$id = intval($_GET['id']);
$message = '';

// Fetch existing login info
$stmt = $conn->prepare("SELECT teacher_id, username, account_status FROM teacher_login WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$login = $result->fetch_assoc();
$stmt->close();

if (!$login) {
    echo "<div class='alert alert-danger'>❌ Login not found.</div>";
    exit();
}

// Handle form update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $status = $_POST['account_status'];
    $new_password = $_POST['password'];

    // Build query
    if (!empty($new_password)) {
        $hashed = password_hash($new_password, PASSWORD_BCRYPT);
        $update = $conn->prepare("UPDATE teacher_login SET username=?, password=?, account_status=? WHERE id=?");
        $update->bind_param("sssi", $username, $hashed, $status, $id);
    } else {
        $update = $conn->prepare("UPDATE teacher_login SET username=?, account_status=? WHERE id=?");
        $update->bind_param("ssi", $username, $status, $id);
    }

    if ($update->execute()) {
        $message = "<div class='alert alert-success'>✅ Updated successfully!</div>";
        // Refresh data
        $login['username'] = $username;
        $login['account_status'] = $status;
    } else {
        $message = "<div class='alert alert-danger'>❌ Error: " . $update->error . "</div>";
    }

    $update->close();
}
?>
<div class="container-fluid py-2 d-flex justify-content-between align-items-center">
    <h1 class="mb-0">Update Teacher</h1>
    <a href="teacher-login.php" class="btn btn-secondary">Back to List</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Update Teacher Login</h4>
                <?= $message ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($login['username']) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">New Password <small class="text-muted">(Leave blank to keep current)</small></label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Account Status</label>
                        <select name="account_status" class="form-select">
                            <option value="active" <?= $login['account_status'] === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $login['account_status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Update Account</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
