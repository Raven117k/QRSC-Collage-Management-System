<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

include 'conn.php';
include 'header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid Student ID.');
}

$student_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM student_info WHERE id = ?");
if (!$stmt) {
    die("Prepare failed: " . htmlspecialchars($conn->error));
}
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student not found.");
}

/**
 * Paths config
 *
 * - $uploadsDirRelative: used in <img src="..."> (web path relative to this script)
 * - $uploadsDirFilesystem: absolute filesystem path used by file_exists()
 *
 * We're assuming this script lives in: .../QRSC/Admin/
 * and uploads live in: .../QRSC/uploads/students/
 *
 * If your project layout differs, change the ../ parts accordingly.
 */
$defaultUrl = '/profile/default.png';          // web path to default image (change if needed)
$uploadsDirRelative = '../uploads/students/';  // web path relative to this PHP file
// compute a filesystem path robustly
$attempt = __DIR__ . '/../uploads/students';
$real = realpath($attempt);
if ($real !== false) {
    $uploadsDirFilesystem = rtrim($real, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
} else {
    // fallback: use the joined path even if realpath fails (Windows dev setups often need this)
    $uploadsDirFilesystem = rtrim($attempt, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
}

/* get and sanitize filename from DB */
$profileImgRaw = isset($student['profile_img']) ? trim($student['profile_img']) : '';
$profileImgSafe = $profileImgRaw !== '' ? basename($profileImgRaw) : '';

$profileImageUrl = $defaultUrl; // default web URL
$filePath = ''; // define so debug always has it

if ($profileImgSafe !== '') {
    // create the filesystem path (unencoded)
    $filePath = $uploadsDirFilesystem . $profileImgSafe;

    // check file existence
    if (file_exists($filePath) && is_file($filePath)) {
        // create web-friendly URL (encode spaces/special chars)
        $profileImageUrl = $uploadsDirRelative . rawurlencode($profileImgSafe);
    } else {
        // if file is missing, fallback to default
        $profileImageUrl = $defaultUrl;
    }
} else {
    // no filename stored
    $profileImageUrl = $defaultUrl;
    $filePath = $uploadsDirFilesystem . '(no filename in DB)';
}

// === DEBUG: show helpful info while testing ===
// Remove or comment these echoes when you're done testing.
echo "<p style='font-family: Arial; color: #444;'>DEBUG ProfileImgSafe: " . htmlspecialchars($profileImgSafe) . "</p>";
echo "<p style='font-family: Arial; color: #444;'>DEBUG ProfileImageUrl: " . htmlspecialchars($profileImageUrl) . "</p>";
echo "<p style='font-family: Arial; color: #444;'>DEBUG FilePath: " . htmlspecialchars($filePath) . "</p>";

// Extra check: if uploads folder likely missing, show a clear message (helps devs)
if (!is_dir($uploadsDirFilesystem)) {
    echo "<p style='color: red; font-weight: bold;'>Warning: uploads folder not found at filesystem path: "
        . htmlspecialchars($uploadsDirFilesystem) . "<br>"
        . "Make sure your uploads are located there or update the \$uploadsDirRelative / \$uploadsDirFilesystem variables.</p>";
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>About Student</title>
    <meta charset="utf-8" />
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
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.08);
        }

        .profile-img {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #4f46e5;
            margin-bottom: 10px;
            background: #fff; /* visible background while image loads */
        }

        h2 {
            margin: 0;
        }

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
            <!-- Use the prepared $profileImageUrl; onerror sets default and prevents loop -->
            <img src="<?= htmlspecialchars($profileImageUrl, ENT_QUOTES, 'UTF-8') ?>" class="profile-img" alt="Profile Image"
                onerror="this.onerror=null;this.src='<?= htmlspecialchars($defaultUrl, ENT_QUOTES, 'UTF-8') ?>';">

            <h2><?= htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p><?= htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') ?> |
                <?= htmlspecialchars($student['phone'], ENT_QUOTES, 'UTF-8') ?></p>
        </center>

        <div class="section">
            <div class="section-title">Personal Info</div>
            <?php
            $info = [
                "Father's Name" => $student['father_name'],
                "Gender" => $student['gender'],
                "Class" => $student['class'],
                "Section" => $student['section'],
                "Admission Date" => $student['admission_date'],
                "Created At" => $student['created_at']
            ];
            foreach ($info as $label => $value) {
                echo '<div class="info-row">
                    <div class="info-label">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . ':</div>
                    <div class="info-value">' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '</div>
                  </div>';
            }
            ?>
        </div>
    </div>

    <center style="margin: 20px;">
        <button id="downloadBtn" onclick="generatePDF()"
            style="padding: 10px 20px; background: #4f46e5; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer;">
            Download as PDF
        </button>
    </center>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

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
            pdf.save("student_profile.pdf");
        }
    </script>

</body>

</html>

<?php include 'footer.php'; ?>
