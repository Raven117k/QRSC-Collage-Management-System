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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle file upload
    $profileImgName = '';
    if (!empty($_FILES['profile_img']['name'])) {
        $targetDir = "uploads/student/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // Create dir if not exists
        }

        $profileImgName = time() . "_" . basename($_FILES['profile_img']['name']);
        $targetFile = $targetDir . $profileImgName;

        if (move_uploaded_file($_FILES['profile_img']['tmp_name'], $targetFile)) {
            // Image uploaded successfully
        } else {
            echo "<div class='alert alert-danger'>Failed to upload image</div>";
            $profileImgName = '';
        }
    }

    // Insert into DB
    $stmt = $conn->prepare("
        INSERT INTO student_info (
            profile_img, full_name, father_name, email, phone, gender, class, section, admission_date
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssssssss",
        $profileImgName,
        $_POST['full_name'],
        $_POST['father_name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['gender'],
        $_POST['class'],
        $_POST['section'],
        $_POST['admission_date']
    );

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Student added successfully</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }

    $stmt->close();
}
?>

<div class="container py-4">
    <h2>Add New Student</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Profile Image</label>
                <input type="file" name="profile_img" class="form-control" accept="image/*" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Father's Name</label>
                <input type="text" name="father_name" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Class</label>
                <input type="text" name="class" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Section</label>
                <input type="text" name="section" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Admission Date</label>
                <input type="date" name="admission_date" class="form-control" required>
            </div>
            <div class="col-12">
                <button class="btn btn-success w-100">Add Student</button>
            </div>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
