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
    // 🔥 1. Handle file upload
    $targetDir = "profile/";
    $filename = basename($_FILES["profile_image"]["name"]);
    $uniqueName = time() . "_" . preg_replace("/[^a-zA-Z0-9.\-_]/", "", $filename); // clean name
    $targetFile = $targetDir . $uniqueName;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($imageFileType, $allowedTypes)) {
        echo "<div class='alert alert-danger'>Only JPG, JPEG, PNG & GIF files are allowed.</div>";
        $uploadOk = 0;
    }

    if ($uploadOk && move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFile)) {
        $profileImagePath = $targetFile;
    } else {
        $profileImagePath = "uploads/default.png"; // fallback
    }

    // 🔗 2. Insert data into DB
    $stmt = $conn->prepare("
        INSERT INTO teacher_info (
            first_name, middle_name, last_name, father_name, email, phone_no, 
            teacher_status, application_status, cnic, dob, other_phone, gender, 
            permanent_address, current_address, place_of_birth, 
            matric_complition_date, matric_awarded_date, matric_certificate,
            fa_complition_date, fa_awarded_date, fa_certificate, 
            ba_complition_date, ba_awarded_date, ba_certificate, 
            ma_complition_date, ma_awarded_date, ma_certificate, 
            last_qualification, state, hire_date, profile_image
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        str_repeat('s', 31),
        $_POST['first_name'],
        $_POST['middle_name'],
        $_POST['last_name'],
        $_POST['father_name'],
        $_POST['email'],
        $_POST['phone_no'],
        $_POST['teacher_status'],
        $_POST['application_status'],
        $_POST['cnic'],
        $_POST['dob'],
        $_POST['other_phone'],
        $_POST['gender'],
        $_POST['permanent_address'],
        $_POST['current_address'],
        $_POST['place_of_birth'],
        $_POST['matric_complition_date'],
        $_POST['matric_awarded_date'],
        $_POST['matric_certificate'],
        $_POST['fa_complition_date'],
        $_POST['fa_awarded_date'],
        $_POST['fa_certificate'],
        $_POST['ba_complition_date'],
        $_POST['ba_awarded_date'],
        $_POST['ba_certificate'],
        $_POST['ma_complition_date'],
        $_POST['ma_awarded_date'],
        $_POST['ma_certificate'],
        $_POST['last_qualification'],
        $_POST['state'],
        $_POST['hire_date'],
        $profileImagePath
    );

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Teacher added successfully 🥳</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }

    $stmt->close();
}
?>


<div class="container-fluid py-2 d-flex justify-content-between align-items-center">
    <h1 class="mb-0">Add New Teacher</h1>
    <a href="teachers.php" class="btn btn-secondary">Back to List</a>
</div>

<div class="container-fluid py-4">
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <!-- ✨ All input fields start here -->
            <div class="col-md-4">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Middle Name</label>
                <input type="text" name="middle_name" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Father Name</label>
                <input type="text" name="father_name" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone No</label>
                <input type="text" name="phone_no" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Other Phone</label>
                <input type="text" name="other_phone" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">CNIC</label>
                <input type="text" name="cnic" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">DOB</label>
                <input type="date" name="dob" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Place of Birth</label>
                <input type="text" name="place_of_birth" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Permanent Address</label>
                <input type="text" name="permanent_address" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Current Address</label>
                <input type="text" name="current_address" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Teacher Status</label>
                <input type="text" name="teacher_status" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Application Status</label>
                <input type="text" name="application_status" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Hire Date</label>
                <input type="date" name="hire_date" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Last Qualification</label>
                <input type="text" name="last_qualification" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">State</label>
                <input type="text" name="state" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Profile Image</label>
                <input type="file" name="profile_image" class="form-control" accept="image/*" required>
            </div>


            <!-- 🎓 Education Fields -->
            <?php
            $degrees = ['matric', 'fa', 'ba', 'ma'];
            foreach ($degrees as $degree) {
                echo '<div class="col-md-4">
                        <label class="form-label">' . strtoupper($degree) . ' Completion Date</label>
                        <input type="date" name="' . $degree . '_complition_date" class="form-control" required>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label">' . strtoupper($degree) . ' Awarded Date</label>
                        <input type="date" name="' . $degree . '_awarded_date" class="form-control" required>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label">' . strtoupper($degree) . ' Certificate</label>
                        <input type="text" name="' . $degree . '_certificate" class="form-control" required>
                      </div>';
            }
            ?>

            <div class="col-12">
                <button type="submit" class="btn btn-success w-100">Submit Teacher Info</button>
            </div>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>