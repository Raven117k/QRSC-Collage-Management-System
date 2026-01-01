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

// Get student ID from URL
$studentId = intval($_GET['id'] ?? 0);

// Fetch existing student data
$stmt = $conn->prepare("SELECT * FROM student_info WHERE id = ?");
$stmt->bind_param("i", $studentId);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    echo "<div class='alert alert-danger'>Student not found</div>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $profileImgName = $student['profile_img']; // default to existing image

    if (!empty($_FILES['profile_img']['name'])) {
        $targetDir = "uploads/student/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $profileImgName = time() . "_" . basename($_FILES['profile_img']['name']);
        $targetFile = $targetDir . $profileImgName;

        if (move_uploaded_file($_FILES['profile_img']['tmp_name'], $targetFile)) {
            // Optional: delete old image
            if (!empty($student['profile_img']) && file_exists($targetDir . $student['profile_img'])) {
                unlink($targetDir . $student['profile_img']);
            }
        } else {
            echo "<div class='alert alert-danger'>Failed to upload image</div>";
            $profileImgName = $student['profile_img'];
        }
    }

    // Update the student
    $stmt = $conn->prepare("
        UPDATE student_info SET
            profile_img = ?, full_name = ?, father_name = ?, email = ?, phone = ?, 
            gender = ?, class = ?, section = ?, admission_date = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "sssssssssi",
        $profileImgName,
        $_POST['full_name'],
        $_POST['father_name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['gender'],
        $_POST['class'],
        $_POST['section'],
        $_POST['admission_date'],
        $studentId
    );

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Student updated successfully</div>";
        // Refresh student data
        $student = array_merge($student, $_POST, ['profile_img' => $profileImgName]);
    } else {
        echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }

    $stmt->close();
}
?>
<div class="container-fluid py-2 d-flex justify-content-between align-items-center">
    <h1 class="mb-0">Update Student</h1>
    <a href="students.php" class="btn btn-secondary">Back to List</a>
</div>
<div class="container py-4">
    <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Current Image</label><br>
                <img src="uploads/student/<?= htmlspecialchars($student['profile_img']) ?>" width="80" class="rounded-circle mb-2">
                <input type="file" name="profile_img" class="form-control" accept="image/*">
            </div>
            <div class="col-md-4">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" value="<?= htmlspecialchars($student['full_name']) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Father's Name</label>
                <input type="text" name="father_name" value="<?= htmlspecialchars($student['father_name']) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($student['phone']) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select" required>
                    <option value="Male" <?= $student['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $student['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Class</label>
                <input type="text" name="class" value="<?= htmlspecialchars($student['class']) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Section</label>
                <input type="text" name="section" value="<?= htmlspecialchars($student['section']) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Admission Date</label>
                <input type="date" name="admission_date" value="<?= htmlspecialchars($student['admission_date']) ?>" class="form-control" required>
            </div>
            <div class="col-12">
                <button class="btn btn-primary w-100">Update Student</button>
            </div>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
