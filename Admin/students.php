<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
?>

<?php
include 'conn.php'; // Your DB
include 'header.php'; // Header must include opening of .body-wrapper & .body-wrapper-inner
?>
<?php if (isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
    <div class="alert alert-success">✅ Student deleted successfully </div>
<?php endif; ?>

<style>
    /* Make table cells less crammed */
    table td,
    table th {
        padding: 10px !important;
        font-size: 14px;
        vertical-align: middle !important;
        white-space: nowrap;
    }

    /* Responsive improvements */
    .table-responsive {
        overflow-x: auto;
    }

    /* Space around buttons */
    .btn-sm {
        margin-bottom: 4px;
    }

    /* Stack buttons on smaller devices */
    @media (max-width: 768px) {

        .table th,
        .table td {
            font-size: 12px;
        }

        .btn-sm {
            width: 100%;
            margin-bottom: 6px;
        }

        td:last-child {
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }

        .container-fluid h4,
        .container-fluid h5 {
            font-size: 16px;
        }

        .card-body {
            padding: 10px;
        }

        .table th {
            white-space: nowrap;
        }
    }

    /* Optional: Hide long text like email/qualification and show ellipsis */
    td {
        max-width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>
<!-- START of main content -->
<div class="container-fluid py-2 d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Add New Student</h5>
    <a href="add-student.php" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="ti ti-user-plus"></i>
        Add Student
    </a>
</div>

<div class="container-fluid py-2">
    <h4 class="mb-4">All Students</h4>
    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered text-center align-middle table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Profile</th>
                        <th>Full Name</th>
                        <th>Father's Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>Class</th>
                        <th>Section</th>
                        <th>Admission Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM student_info ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $fullName = $row['full_name'];
                            $profileImage = (!empty($row['profile_img']) && file_exists('uploads/student/' . $row['profile_img'])) ?
                                '<img src="uploads/student/' . $row['profile_img'] . '" width="50" height="50" class="rounded-circle">' :
                                '<img src="uploads/student/default.jpg" width="50" height="50" class="rounded-circle">';


                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$profileImage}</td>
                                <td>{$fullName}</td>
                                <td>{$row['father_name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['phone']}</td>
                                <td>{$row['gender']}</td>
                                <td>{$row['class']}</td>
                                <td>{$row['section']}</td>
                                <td>{$row['admission_date']}</td>
                                <td>
                                <a href='update-student.php?id={$row['id']}' class='btn btn-sm btn-warning me-1'>
                                    <i class='ti ti-edit'></i> Update</a>
                                <br>
                                <a href='about-student.php?id={$row['id']}' class='btn btn-sm btn-primary me-1'>
                                    <i class='ti ti-edit'></i> About</a>
                                <br>
                                <a href='delete-student.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure you want to delete this Student?\")'>
                                     <i class='ti ti-trash'></i> Delete</a>
                                </td>

                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='11'>No Students found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- END of main content -->

<?php include 'footer.php'; ?>