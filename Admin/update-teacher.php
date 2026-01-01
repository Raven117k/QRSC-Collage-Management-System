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

$id = intval($_GET['id'] ?? 0);

if (!$id) {
    die("<div class='alert alert-danger'>No ID provided for teacher update.</div>");
}

$stmt = $conn->prepare("SELECT * FROM teacher_info WHERE teacher_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$teacher = $result->fetch_assoc();
$stmt->close();

if (!$teacher) {
    die("<div class='alert alert-danger'>Teacher not found with ID: $id</div>");
}

// Get teacher data by ID
$teacher_id = intval($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE teacher_info SET 
        first_name=?, middle_name=?, last_name=?, father_name=?, email=?, phone_no=?, 
        teacher_status=?, application_status=?, cnic=?, dob=?, other_phone=?, gender=?, 
        permanent_address=?, current_address=?, place_of_birth=?, 
        matric_complition_date=?, matric_awarded_date=?, matric_certificate=?,
        fa_complition_date=?, fa_awarded_date=?, fa_certificate=?, 
        ba_complition_date=?, ba_awarded_date=?, ba_certificate=?, 
        ma_complition_date=?, ma_awarded_date=?, ma_certificate=?, 
        last_qualification=?, state=?, hire_date=?
        WHERE teacher_id=?");

    $stmt->bind_param(
        str_repeat('s', 30) . 'i',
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
        $teacher_id
    );

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Teacher updated successfully</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
} else {
    // Pre-fill form
    $result = $conn->query("SELECT * FROM teacher_info WHERE teacher_id = $teacher_id");
    $teacher = $result->fetch_assoc();
}
?>

<div class="container-fluid py-2 d-flex justify-content-between align-items-center">
    <h1 class="mb-0">Update Teacher</h1>
    <a href="teachers.php" class="btn btn-secondary">Back to List</a>
</div>

<div class="container-fluid py-4">
    <form action="" method="POST">
        <div class="row g-3">
            <?php
            $fields = [
                'first_name', 'middle_name', 'last_name', 'father_name', 'email', 'phone_no', 'other_phone',
                'cnic', 'gender', 'dob', 'place_of_birth', 'permanent_address', 'current_address',
                'teacher_status', 'application_status', 'hire_date', 'last_qualification', 'state'
            ];

            foreach ($fields as $field) {
                $label = ucwords(str_replace('_', ' ', $field));
                $type = ($field === 'dob' || $field === 'hire_date') ? 'date' : 'text';
                echo "<div class='col-md-4'>
                    <label class='form-label'>$label</label>
                    <input type='$type' name='$field' class='form-control' value='" . htmlspecialchars($teacher[$field]) . "' required>
                </div>";
            }

            $degrees = ['matric', 'fa', 'ba', 'ma'];
            foreach ($degrees as $degree) {
                echo "<div class='col-md-4'>
                        <label class='form-label'>" . strtoupper($degree) . " Completion Date</label>
                        <input type='date' name='". $degree ."_complition_date' class='form-control' value='". htmlspecialchars($teacher[$degree.'_complition_date']) ."' required>
                    </div>
                    <div class='col-md-4'>
                        <label class='form-label'>" . strtoupper($degree) . " Awarded Date</label>
                        <input type='date' name='". $degree ."_awarded_date' class='form-control' value='". htmlspecialchars($teacher[$degree.'_awarded_date']) ."' required>
                    </div>
                    <div class='col-md-4'>
                        <label class='form-label'>" . strtoupper($degree) . " Certificate</label>
                        <input type='text' name='". $degree ."_certificate' class='form-control' value='". htmlspecialchars($teacher[$degree.'_certificate']) ."' required>
                    </div>";
            }
            ?>

            <div class="col-12">
                <button type="submit" class="btn btn-primary w-100">Update Teacher Info</button>
            </div>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
