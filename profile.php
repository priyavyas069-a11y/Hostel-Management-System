<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];


// ✅ GET STUDENT DATA
$query = "SELECT * FROM students WHERE id='$student_id'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
} else {
    echo "No student data found!";
    exit();
}


// ✅ GET FEE DATA
$fee_query = "SELECT * FROM fees WHERE student_id='$student_id'";
$fee_result = mysqli_query($conn, $fee_query);

if(mysqli_num_rows($fee_result) > 0){
    $fee = mysqli_fetch_assoc($fee_result);
    $pending = $fee['total_fee'] - $fee['paid_fee'];
} else {
    // default values if no fee record
    $fee = [
        'total_fee' => 0,
        'paid_fee' => 0,
        'status' => 'Pending'
    ];
    $pending = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">
        <h3 class="text-center mb-4">👤 My Profile</h3>

        <table class="table table-bordered">

            <tr>
                <th>Name</th>
                <td><?php echo $row['name'] ?? ''; ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?php echo $row['email'] ?? ''; ?></td>
            </tr>

            <tr>
                <th>Course</th>
                <td><?php echo $row['course'] ?? ''; ?></td>
            </tr>

            <tr>
                <th>Year</th>
                <td><?php echo $row['year'] ?? ''; ?></td>
            </tr>

            <tr>
                <th>Phone</th>
                <td><?php echo $row['phone'] ?? ''; ?></td>
            </tr>

            <!-- 💰 FEES SECTION -->
            <tr>
                <th>Total Fee</th>
                <td>₹ <?php echo $fee['total_fee']; ?></td>
            </tr>

            <tr>
                <th>Paid</th>
                <td class="text-success">₹ <?php echo $fee['paid_fee']; ?></td>
            </tr>

            <tr>
                <th>Pending</th>
                <td class="text-danger">₹ <?php echo $pending; ?></td>
            </tr>

            <tr>
    <th>Status</th>
    <td>
        <?php if($pending == 0) { ?>
            <span class="badge bg-success">Paid</span>
        <?php } else { ?>
            <span class="badge bg-warning text-dark">Pending</span>
        <?php } ?>
    </td>
</tr>
        </table>

        <div class="text-center">
            <a href="dashboard.php" class="btn btn-secondary">⬅ Back</a>
        </div>

    </div>

</div>

</body>
</html>