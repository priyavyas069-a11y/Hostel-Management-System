<?php
session_start();

// Include database connection
include("config/db.php");

// Handle Quick Message Submission
if (isset($_POST['send_message'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    // Check if user exists
    $check_user = "SELECT id FROM students WHERE email = '$email'";
    $result = mysqli_query($conn, $check_user);
    
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $student_id = $user['id'];
    } else {
        // Create temporary user for non-registered visitors
        $insert_user = "INSERT INTO students (name, email, password, course, year, phone) 
                        VALUES ('$name', '$email', 'temp123', 'Guest', 'Guest', 'N/A')";
        if (mysqli_query($conn, $insert_user)) {
            $student_id = mysqli_insert_id($conn);
        } else {
            $student_id = 0;
        }
    }
    
    // Save to complaints table
    $subject = "Quick Inquiry from " . $name;
    $query = "INSERT INTO complaints (student_id, subject, message, status, created_at) 
              VALUES ('$student_id', '$subject', '$message', 'Pending', NOW())";
    
    if (mysqli_query($conn, $query)) {
        $success_msg = "✅ Thank you! Your message has been sent successfully!";
    } else {
        $error_msg = "❌ Failed to send message. Please try again.";
    }
}
?>

<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hostel Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
  <div class="container">

    <a class="navbar-brand fw-bold" href="#">
      Hostel<span class="text-primary">MS</span>
    </a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto align-items-center">

        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>

        <!-- 🔐 LOGIN / LOGOUT LOGIC -->
        <?php if(isset($_SESSION['student_id'])) { ?>

            <li class="nav-item">
              <span class="text-white me-3">👋 <?php echo $_SESSION['student_name']; ?></span>
            </li>

            <li class="nav-item">
              <a href="student/logout.php" class="btn btn-danger">Logout</a>
            </li>

        <?php } else { ?>

            <li class="nav-item">
              <a href="student/login.php" class="btn btn-outline-light ms-3">Login</a>
            </li>

            <li class="nav-item">
              <a href="student/register.php" class="btn btn-primary ms-2">Register</a>
            </li>

        <?php } ?>

      </ul>
    </div>

  </div>
</nav>

<!-- HOME -->
<section id="home" class="home d-flex align-items-center text-center text-white">
  <div class="container">
    <h1 class="display-4 fw-bold">Hostel Management System</h1>
    <p class="lead">Manage hostel activities easily and efficiently</p>

    <?php if(!isset($_SESSION['student_id'])) { ?>
        <a href="student/register.php" class="btn btn-primary mt-3">Get Started</a>
    <?php } else { ?>
        <a href="student/dashboard.php" class="btn btn-success mt-3">Go to Dashboard</a>
    <?php } ?>

  </div>
</section><!-- FEATURES SECTION - 6 Important Features -->
<section id="features" class="py-5">
    <div class="container">
        
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Key Features</h2>
            <p class="text-muted fs-5">Everything you need for hassle-free hostel management</p>
            <div class="mx-auto" style="width: 60px; height: 3px; background: #0d6efd;"></div>
        </div>

        <div class="row g-4">
            
            <!-- Feature 1: Student Registration -->
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <h4 class="fw-bold mb-3">📝 Student Registration</h4>
                    <p class="text-muted mb-0">Easy and quick registration process for new students with secure data storage</p>
                </div>
            </div>

            <!-- Feature 2: Secure Login System -->
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <h4 class="fw-bold mb-3">🔐 Secure Login System</h4>
                    <p class="text-muted mb-0">Protected access with session management and secure authentication</p>
                </div>
            </div>

            <!-- Feature 3: Complaint Management -->
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <h4 class="fw-bold mb-3">💬 Complaint Management</h4>
                    <p class="text-muted mb-0">Raise complaints, track status, and get quick resolutions</p>
                </div>
            </div>

            <!-- Feature 4: Notice Board -->
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <h4 class="fw-bold mb-3">📢 Notice Board</h4>
                    <p class="text-muted mb-0">Real-time updates and important announcements for students</p>
                </div>
            </div>

            <!-- Feature 5: Fee Management -->
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <h4 class="fw-bold mb-3">💰 Fee Management</h4>
                    <p class="text-muted mb-0">Check fee status, due dates, and payment history at a glance</p>
                </div>
            </div>

            <!-- Feature 6: Room Management -->
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <h4 class="fw-bold mb-3">🏠 Room Management</h4>
                    <p class="text-muted mb-0">Easy room allocation, availability check, and change requests</p>
                </div>
            </div>

        </div>

        <!-- CTA Button -->
        <div class="text-center mt-5">
            <a href="student/register.php" class="btn btn-primary btn-lg px-5 py-3 rounded-pill">
                Get Started →
            </a>
        </div>
    </div>
</section>


<!-- ABOUT -->
<section id="about" class="py-5">
  <div class="container text-center">
    <h2 class="mb-4">About Our Hostel</h2>
    <p class="mb-5">Our hostel provides comfortable living, hygienic food, and a safe environment for students.</p>

    <div class="row">

      <div class="col-md-4 mb-4">
        <div class="card shadow">
          <img src="images/room2.webp" class="card-img-top">
          <div class="card-body">
            <h5>Comfortable Rooms</h5>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card shadow">
          <img src="images/mess.avif" class="card-img-top">
          <div class="card-body">
            <h5>Hygienic Mess</h5>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card shadow">
          <img src="images/canteen.avif" class="card-img-top">
          <div class="card-body">
            <h5>Canteen</h5>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card shadow">
          <img src="images/outside.webp" class="card-img-top">
          <div class="card-body">
            <h5>Hostel Building</h5>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card shadow">
          <img src="images/study.avif" class="card-img-top">
          <div class="card-body">
            <h5>Study Area</h5>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card shadow">
          <img src="images/security.avif" class="card-img-top">
          <div class="card-body">
            <h5>24/7 Security</h5>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- PREMIUM FOOTER -->
<footer class="footer-premium text-white pt-5 pb-3 mt-5">

<div class="container">
  <div class="row">

    <!-- 🏠 ADDRESS -->
    <div class="col-md-4 mb-4">
      <h5 class="fw-bold">🏠 Hostel Address</h5>
      <p>
        XYZ Hostel,<br>
        Near College Campus,<br>
        Ahmedabad, Gujarat
      </p>
      <p>📞 +91 9876543210</p>
      <p>📧 hostel@gmail.com</p>
    </div>

    <!-- 💬 QUICK MESSAGE -->
<div class="col-md-4 mb-4">
    <h5 class="fw-bold">💬 Quick Inquiry</h5>

    <?php if(isset($success_msg)) { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <?php if(isset($error_msg)) { ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <form method="POST" action="">
        <input type="text" name="name" class="form-control mb-2" placeholder="Your Name" required>
        <input type="email" name="email" class="form-control mb-2" placeholder="Your Email" required>
        <textarea name="message" class="form-control mb-2" placeholder="Your Message" rows="3" required></textarea>

        <button type="submit" name="send_message" class="btn btn-gradient w-100">
            Send Message 🚀
        </button>
    </form>
</div>

<!-- 🌟 ABOUT + SOCIAL -->
<div class="col-md-4 mb-4">
    <h5 class="fw-bold">About Hostel</h5>
    <p>
        Safe, secure, and student-friendly hostel with modern facilities and 24/7 support.
    </p>

    <h6 class="mt-3">Follow Us</h6>

    <div class="social-icons">
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-twitter"></i></a>
        <a href="#"><i class="bi bi-linkedin"></i></a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>