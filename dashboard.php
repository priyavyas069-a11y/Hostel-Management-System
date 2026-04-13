<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'] ?? "Student";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-light">

<!-- Navbar -->
<!-- Navbar - Updated -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">🏠 Hostel Management System</a>
        <div>
            <a href="../index.php" class="btn btn-outline-light btn-sm me-2">
                <i class="fas fa-home"></i> Home
            </a>
            <span class="text-white me-2">Welcome, <?php echo htmlspecialchars($student_name); ?></span>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    
    <!-- Welcome Card -->
    <div class="card bg-primary text-white mb-4">
        <div class="card-body">
            <h4>Welcome, <?php echo htmlspecialchars($student_name); ?>! 👋</h4>
            <p>Manage your hostel activities from here</p>
        </div>
    </div>

    <!-- Dashboard Menu Cards -->
    <div class="row">
        
        <!-- My Complaints Card -->
        <div class="col-md-4 mb-4">
            <div class="card shadow text-center h-100">
                <div class="card-body">
                    <i class="fas fa-file-alt fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">My Complaints</h5>
                    <p class="card-text">View all your submitted complaints and their status</p>
                    <a href="my_complaints.php" class="btn btn-primary">View Complaints</a>
                </div>
            </div>
        </div>

        <!-- Submit Complaint Card -->
        <div class="col-md-4 mb-4">
            <div class="card shadow text-center h-100">
                <div class="card-body">
                    <i class="fas fa-pen-alt fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Submit Complaint</h5>
                    <p class="card-text">Raise a new complaint or issue regarding hostel facilities</p>
                    <a href="complaint.php" class="btn btn-success">New Complaint</a>
                </div>
            </div>
        </div>

        <!-- My Profile Card -->
        <div class="col-md-4 mb-4">
            <div class="card shadow text-center h-100">
                <div class="card-body">
                    <i class="fas fa-user fa-3x text-info mb-3"></i>
                    <h5 class="card-title">My Profile</h5>
                    <p class="card-text">View and update your personal information</p>
                    <a href="profile.php" class="btn btn-info">View Profile</a>
                </div>
            </div>
        </div>

        <!-- Edit Profile Card -->
        <div class="col-md-4 mb-4">
            <div class="card shadow text-center h-100">
                <div class="card-body">
                    <i class="fas fa-edit fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Edit Profile</h5>
                    <p class="card-text">Update your phone number, year, and other details</p>
                    <a href="edit_profile.php" class="btn btn-warning">Edit Profile</a>
                </div>
            </div>
        </div>

        <!-- Fee Status Card -->
        <div class="col-md-4 mb-4">
            <div class="card shadow text-center h-100">
                <div class="card-body">
                    <i class="fas fa-rupee-sign fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">Fee Status</h5>
                    <p class="card-text">Check your hostel fee payment status</p>
                    <a href="fees_status.php" class="btn btn-danger">Check Fees</a>
                </div>
            </div>
        </div>

        <!-- Notice Board Card -->
        <div class="col-md-4 mb-4">
            <div class="card shadow text-center h-100">
                <div class="card-body">
                    <i class="fas fa-bullhorn fa-3x text-secondary mb-3"></i>
                    <h5 class="card-title">Notice Board</h5>
                    <p class="card-text">View latest announcements and notices</p>
                    <a href="notice.php" class="btn btn-secondary">View Notices</a>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Footer -->
<footer class="text-center text-muted mt-5 mb-3">
    <p>© 2026 Hostel Management System | Developed by Priya Vyas</p>
</footer>

</body>
</html>