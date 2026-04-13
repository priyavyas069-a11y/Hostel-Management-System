<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$success = "";
$error = "";

// Fetch current student data
$query = "SELECT * FROM students WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

// Update profile
if (isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $parent_phone = mysqli_real_escape_string($conn, $_POST['parent_phone']);
    
    // Check if email already exists for another user
    $check_email = "SELECT id FROM students WHERE email = ? AND id != ?";
    $stmt = mysqli_prepare($conn, $check_email);
    mysqli_stmt_bind_param($stmt, "si", $email, $student_id);
    mysqli_stmt_execute($stmt);
    $email_result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($email_result) > 0) {
        $error = "❌ Email already exists for another student!";
    } else {
        // Update query
        $update_query = "UPDATE students SET 
                         name = ?, 
                         email = ?, 
                         course = ?, 
                         year = ?, 
                         phone = ?, 
                         address = ?, 
                         parent_phone = ? 
                         WHERE id = ?";
        
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "sssssssi", $name, $email, $course, $year, $phone, $address, $parent_phone, $student_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "✅ Profile updated successfully!";
            // Refresh student data
            $query = "SELECT * FROM students WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "i", $student_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $student = mysqli_fetch_assoc($result);
            
            // Update session name
            $_SESSION['student_name'] = $student['name'];
        } else {
            $error = "❌ Failed to update profile. Please try again.";
        }
    }
}

// Change password
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Verify current password
    $pass_query = "SELECT password FROM students WHERE id = ?";
    $stmt = mysqli_prepare($conn, $pass_query);
    mysqli_stmt_bind_param($stmt, "i", $student_id);
    mysqli_stmt_execute($stmt);
    $pass_result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($pass_result);
    
    if ($user['password'] != $current_password) {
        $pass_error = "❌ Current password is incorrect!";
    } elseif ($new_password != $confirm_password) {
        $pass_error = "❌ New passwords do not match!";
    } elseif (strlen($new_password) < 4) {
        $pass_error = "❌ Password must be at least 4 characters!";
    } else {
        $update_pass = "UPDATE students SET password = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_pass);
        mysqli_stmt_bind_param($stmt, "si", $new_password, $student_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $pass_success = "✅ Password changed successfully!";
        } else {
            $pass_error = "❌ Failed to change password!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile - Hostel Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .profile-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 30px;
            color: white;
            text-align: center;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
        
        .profile-avatar i {
            font-size: 50px;
            color: #667eea;
        }
        
        .form-section {
            padding: 30px;
        }
        
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-save {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
        }
        
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .info-text {
            font-size: 12px;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .alert-custom {
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <!-- Back Button -->
            <a href="dashboard.php" class="btn btn-light mb-3">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            
            <div class="profile-card">
                <!-- Header -->
                <div class="profile-header">
                    <div class="profile-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h3 class="mb-1">Edit Profile</h3>
                    <p class="mb-0 opacity-75">Update your personal information</p>
                </div>
                
                <!-- Success/Error Messages -->
                <?php if($success != ""): ?>
                    <div class="alert alert-success alert-custom m-3">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                
                <?php if($error != ""): ?>
                    <div class="alert alert-danger alert-custom m-3">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <!-- Profile Form -->
                <div class="form-section">
                    <form method="POST" action="">
                        <div class="row">
                            <!-- Full Name -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-user"></i> Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" class="form-control" 
                                       value="<?php echo htmlspecialchars($student['name']); ?>" required>
                            </div>
                            
                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-envelope"></i> Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($student['email']); ?>" required>
                            </div>
                            
                            <!-- Course -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-graduation-cap"></i> Course
                                </label>
                                <select name="course" class="form-select">
                                    <option value="B.Tech" <?php echo ($student['course'] == 'B.Tech') ? 'selected' : ''; ?>>B.Tech</option>
                                    <option value="MBA" <?php echo ($student['course'] == 'MBA') ? 'selected' : ''; ?>>MBA</option>
                                    <option value="BCA" <?php echo ($student['course'] == 'BCA') ? 'selected' : ''; ?>>BCA</option>
                                    <option value="MCA" <?php echo ($student['course'] == 'MCA') ? 'selected' : ''; ?>>MCA</option>
                                    <option value="B.Sc" <?php echo ($student['course'] == 'B.Sc') ? 'selected' : ''; ?>>B.Sc</option>
                                    <option value="Other" <?php echo ($student['course'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            
                            <!-- Year -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-calendar"></i> Year
                                </label>
                                <select name="year" class="form-select">
                                    <option value="1st Year" <?php echo ($student['year'] == '1st Year') ? 'selected' : ''; ?>>1st Year</option>
                                    <option value="2nd Year" <?php echo ($student['year'] == '2nd Year') ? 'selected' : ''; ?>>2nd Year</option>
                                    <option value="3rd Year" <?php echo ($student['year'] == '3rd Year') ? 'selected' : ''; ?>>3rd Year</option>
                                    <option value="4th Year" <?php echo ($student['year'] == '4th Year') ? 'selected' : ''; ?>>4th Year</option>
                                </select>
                            </div>
                            
                            <!-- Phone Number -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-phone"></i> Phone Number
                                </label>
                                <input type="tel" name="phone" class="form-control" 
                                       value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>" 
                                       placeholder="Enter your phone number">
                                <div class="info-text">10-digit mobile number</div>
                            </div>
                            
                            <!-- Parent/Guardian Phone -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-users"></i> Parent/Guardian Phone
                                </label>
                                <input type="tel" name="parent_phone" class="form-control" 
                                       value="<?php echo htmlspecialchars($student['parent_phone'] ?? ''); ?>" 
                                       placeholder="Emergency contact number">
                                <div class="info-text">For emergency contact</div>
                            </div>
                            
                            <!-- Address -->
                            <div class="col-12 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-home"></i> Address
                                </label>
                                <textarea name="address" class="form-control" rows="3" 
                                          placeholder="Enter your complete address"><?php echo htmlspecialchars($student['address'] ?? ''); ?></textarea>
                            </div>
                            
                            <!-- Buttons -->
                            <div class="col-12 mt-3">
                                <button type="submit" name="update_profile" class="btn btn-save text-white px-4">
                                    <i class="fas fa-save"></i> Save Changes
                                </button>
                                <a href="dashboard.php" class="btn btn-secondary px-4 ms-2">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Change Password Section -->
            <div class="profile-card mt-4">
                <div class="profile-header" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                    <div class="profile-avatar">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3 class="mb-1">Change Password</h3>
                    <p class="mb-0 opacity-75">Update your login password</p>
                </div>
                
                <div class="form-section">
                    <?php if(isset($pass_success) && $pass_success != ""): ?>
                        <div class="alert alert-success alert-custom">
                            <i class="fas fa-check-circle"></i> <?php echo $pass_success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(isset($pass_error) && $pass_error != ""): ?>
                        <div class="alert alert-danger alert-custom">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $pass_error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_password" class="form-control" required>
                                <div class="info-text">Minimum 4 characters</div>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" name="change_password" class="btn btn-danger px-4">
                                    <i class="fas fa-key"></i> Change Password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>