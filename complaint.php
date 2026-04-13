<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
}

$success = "";
$error = "";

if (isset($_POST['submit'])) {
    $student_id = $_SESSION['student_id'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    if ($subject != "" && $message != "") {
        $query = "INSERT INTO complaints (student_id, subject, message)
                  VALUES ('$student_id','$subject','$message')";

        if (mysqli_query($conn, $query)) {
            $success = "✅ Complaint submitted successfully!";
        } else {
            $error = "❌ Something went wrong!";
        }
    } else {
        $error = "❌ All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Complaint</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(to right, #2980b9, #6dd5fa);">

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">

    <div class="card shadow p-4" style="width: 400px; border-radius: 15px;">
        
        <h3 class="text-center mb-3">📝 Submit Complaint</h3>

        <!-- MESSAGE BOX -->
        <?php if($success != "") { ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php } ?>

        <?php if($error != "") { ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>

        <form method="post">

            <div class="mb-3">
                <input type="text" name="subject" class="form-control" placeholder="Subject" required>
            </div>

            <div class="mb-3">
                <textarea name="message" class="form-control" placeholder="Describe your issue..." rows="4" required></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100">
                Submit Complaint
            </button>

        </form>

        <div class="text-center mt-3">
            <a href="dashboard.php" class="btn btn-outline-dark btn-sm">⬅ Back</a>
        </div>

    </div>

</div>

<!-- FOOTER -->
<footer class="text-center text-white mt-4">
    <p>© 2026 Hostel Management System | Developed by Priya Vyas</p>
</footer>

</body>
</html>