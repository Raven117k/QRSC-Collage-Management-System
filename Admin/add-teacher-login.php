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

// Fetch teacher list from teacher_info
$teachers = [];
$res = $conn->query("SELECT teacher_id, first_name, last_name FROM teacher_info ORDER BY first_name,last_name ASC");
while ($row = $res->fetch_assoc()) {
    $teachers[] = $row;
}

// Handle form submission
$message = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $teacher_id = intval($_POST['teacher_id']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $status = $_POST['account_status'];

    // Check if username exists
    $check = $conn->prepare("SELECT id FROM teacher_login WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = '<div class="alert alert-danger">🚫 Username already exists!</div>';
    } else {
        $stmt = $conn->prepare("INSERT INTO teacher_login (teacher_id, username, password, account_status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $teacher_id, $username, $password, $status);

        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">✅ Teacher login account created!</div>';
        } else {
            $message = '<div class="alert alert-danger">❌ Error: ' . $stmt->error . '</div>';
        }
        $stmt->close();
    }
    $check->close();
}
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Create Teacher Login Account</h4>
                <?= $message ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="teacher_id" class="form-label">Select Teacher</label>
                        <select name="teacher_id" id="teacher_id" class="form-select" required>
                            <option value="">-- Choose Teacher --</option>
                            <?php foreach ($teachers as $t): ?>
                                <option value="<?= $t['teacher_id'] ?>">
                                    <?= htmlspecialchars($t['first_name'] . ' ' . $t['last_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Account Status</label>
                        <select name="account_status" class="form-select">
                            <option value="active" selected>Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Create Account</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>