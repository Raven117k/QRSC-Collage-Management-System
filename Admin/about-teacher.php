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

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid Teacher ID.');
}

$teacher_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM teacher_info WHERE teacher_id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
$teacher = $result->fetch_assoc();
$stmt->close();

if (!$teacher) {
    die("Teacher not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>About Teacher</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f3f4f6;
            margin: 0;
        }
        .profile-container {
            max-width: 1000px;
            margin: 40px auto;
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 0 30px rgba(0,0,0,0.08);
        }
        .profile-img {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #4f46e5;
            margin-bottom: 10px;
        }
        h2 { margin: 0; }
        .section {
            margin-top: 30px;
        }
        .section-title {
            font-size: 20px;
            margin-bottom: 10px;
            color: #1f2937;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 4px;
        }
        .info-row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }
        .info-label {
            width: 220px;
            font-weight: 600;
            color: #374151;
        }
        .info-value {
            flex: 1;
            color: #4b5563;
        }

        /* Hide button when printing */
        @media print {
            #downloadBtn {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="profile-container" id="profile-content">
    <center>
        <img src="<?= !empty($teacher['profile_image']) ? htmlspecialchars($teacher['profile_image']) : 'profile/1.jpg' ?>" class="profile-img" alt="Profile Image">
        <h2><?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['middle_name'] . ' ' . $teacher['last_name']) ?></h2>
        <p><?= htmlspecialchars($teacher['email']) ?> | <?= htmlspecialchars($teacher['phone_no']) ?></p>
    </center>

    <div class="section">
        <div class="section-title">Personal Info</div>
        <?php
        $info = [
            "Father's Name" => $teacher['father_name'],
            "CNIC" => $teacher['cnic'],
            "Date of Birth" => $teacher['dob'],
            "Gender" => $teacher['gender'],
            "Other Phone" => $teacher['other_phone'],
            "Place of Birth" => $teacher['place_of_birth'],
            "Permanent Address" => $teacher['permanent_address'],
            "Current Address" => $teacher['current_address'],
            "State" => $teacher['state'],
            "Teacher Status" => $teacher['teacher_status'],
            "Application Status" => $teacher['application_status'],
            "Hire Date" => $teacher['hire_date']
        ];
        foreach ($info as $label => $value) {
            echo '<div class="info-row">
                    <div class="info-label">'.$label.':</div>
                    <div class="info-value">'.htmlspecialchars($value).'</div>
                  </div>';
        }
        ?>
    </div>

    <div class="section">
        <div class="section-title">Education History</div>
        <?php
        $edu = [
            "Matric Completion Date" => $teacher['matric_complition_date'],
            "Matric Awarded Date" => $teacher['matric_awarded_date'],
            "Matric Certificate" => $teacher['matric_certificate'],
            "FA Completion Date" => $teacher['fa_complition_date'],
            "FA Awarded Date" => $teacher['fa_awarded_date'],
            "FA Certificate" => $teacher['fa_certificate'],
            "BA Completion Date" => $teacher['ba_complition_date'],
            "BA Awarded Date" => $teacher['ba_awarded_date'],
            "BA Certificate" => $teacher['ba_certificate'],
            "MA Completion Date" => $teacher['ma_complition_date'],
            "MA Awarded Date" => $teacher['ma_awarded_date'],
            "MA Certificate" => $teacher['ma_certificate'],
            "Last Qualification" => $teacher['last_qualification']
        ];
        foreach ($edu as $label => $value) {
            echo '<div class="info-row">
                    <div class="info-label">'.$label.':</div>
                    <div class="info-value">'.htmlspecialchars($value).'</div>
                  </div>';
        }
        ?>
    </div>
</div>

<!-- 💾 PDF Button -->
<center style="margin: 20px;">
    <button id="downloadBtn" onclick="generatePDF()" style="padding: 10px 20px; background: #4f46e5; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer;">
        Download as PDF
    </button>
</center>

<!-- 📦 Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<!-- 💡 Export Script -->
<script>
    async function generatePDF() {
        const { jsPDF } = window.jspdf;
        const container = document.getElementById("profile-content");

        const canvas = await html2canvas(container, { scale: 2 });

        const imgData = canvas.toDataURL("image/png");
        const pdf = new jsPDF({
            orientation: 'portrait',
            unit: 'px',
            format: [canvas.width, canvas.height]
        });

        pdf.addImage(imgData, 'PNG', 0, 0, canvas.width, canvas.height);
        pdf.save("teacher_profile.pdf");
    }
</script>

</body>
</html>

<?php include 'footer.php'; ?>
