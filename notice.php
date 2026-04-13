<?php
include("../config/db.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notice Board</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center mb-4">📢 Notice Board</h2>

    <div class="row">

    <?php
    $query = "SELECT * FROM notices ORDER BY date DESC";
    $result = mysqli_query($conn, $query);

    while($row = mysqli_fetch_assoc($result)){
    ?>

        <div class="col-md-6 mb-4">
            <div class="card shadow border-0">
                <div class="card-body">

                    <h5 class="card-title text-primary">
                        <?php echo $row['title']; ?>
                    </h5>

                    <p class="card-text">
                        <?php echo $row['message']; ?>
                    </p>

                    <small class="text-muted">
                        <?php echo $row['date']; ?>
                    </small>

                </div>
            </div>
        </div>

    <?php } ?>

    </div>

    <div class="text-center mt-3">
        <a href="dashboard.php" class="btn btn-dark">⬅ Back</a>
    </div>

</div>

</body>
</html>