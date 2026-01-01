<?php
session_start();
include 'conn.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Check Admin Table
    $stmt = $conn->prepare("SELECT id, username, password, 'admin' AS role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $adminResult = $stmt->get_result();

    // Check Teacher Table
    $stmt2 = $conn->prepare("SELECT id, username, password, teacher_id, 'teacher' AS role FROM teacher_login WHERE username = ? AND account_status = 'active'");
    $stmt2->bind_param("s", $username);
    $stmt2->execute();
    $teacherResult = $stmt2->get_result();

    $user = null;

    // Admin Login
    if ($adminResult->num_rows === 1) {
        $user = $adminResult->fetch_assoc();
    }
    // Teacher Login
    elseif ($teacherResult->num_rows >= 1) {
        while ($row = $teacherResult->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $user = $row;
                $_SESSION['teacher_id'] = $row['teacher_id']; // 💾 Save teacher_id for later use
                break;
            }
        }
    }

    // ✅ Set session and redirect
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: ./Admin/index.php");
        } else {
            header("Location: ./Teacher/index.php");
        }
        exit;
    } else {
        $error = "❌ Invalid credentials or inactive account";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Admin & Teacher Portal</title>
  <link rel="shortcut icon" type="image/png" href="./assets/images/logo.png" />
  <link rel="stylesheet" href="./assets/css/styles.min.css" />
</head>
<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6"
    data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
    <div class="position-relative overflow-hidden text-bg-light min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <a href="#" class="text-nowrap logo-img text-center d-block py-3 w-100">
                  <img src="./assets/images/logo.png" alt="Logo" style="height:100px;">
                </a>
                <p class="text-center mb-4">Admin & Teacher Portal</p>

                <?php if (!empty($error)) : ?>
                  <div class="alert alert-danger text-center"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                  <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" id="username" required>
                  </div>
                  <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password" required>
                  </div>
                  <button type="submit" class="btn btn-primary w-100 py-2 fs-5 mb-4 rounded-2">Sign In</button>
                </form>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="./assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="./assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>
</html>
