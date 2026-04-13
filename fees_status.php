<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'] ?? "Student";

// Get student details
$student_query = "SELECT * FROM students WHERE id = ?";
$stmt = mysqli_prepare($conn, $student_query);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$student_result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($student_result);

// Check if fee record exists
$fee_query = "SELECT * FROM fees WHERE student_id = ?";
$stmt = mysqli_prepare($conn, $fee_query);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$fee_result = mysqli_stmt_get_result($stmt);

// Default fee data (showing PAID status by default)
if(mysqli_num_rows($fee_result) > 0) {
    $fee = mysqli_fetch_assoc($fee_result);
} else {
    // Default: FULLY PAID status
    $fee = [
        'total_fee' => 85000,
        'paid_fee' => 85000,  // Fully paid
        'status' => 'Paid',
        'due_date' => date('Y-m-d', strtotime('-30 days')) // Already paid
    ];
}

$pending_amount = $fee['total_fee'] - $fee['paid_fee'];
$payment_percentage = ($fee['paid_fee'] / $fee['total_fee']) * 100;
$is_paid = ($pending_amount == 0);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fee Status - Hostel Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .fee-container {
            padding: 40px 20px;
        }

        /* Header Styles */
        .fee-header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
            animation: fadeInDown 0.8s ease;
        }

        .fee-header h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .fee-header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        /* Main Card */
        .main-card {
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            animation: fadeInUp 0.8s ease;
        }

        /* Status Banner */
        .status-banner {
            padding: 30px;
            text-align: center;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .status-banner.paid {
            background: linear-gradient(135deg, #28a745, #20c997);
        }

        .status-icon {
            font-size: 4rem;
            margin-bottom: 15px;
        }

        .status-banner h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .status-banner p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Amount Cards */
        .amount-grid {
            padding: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .amount-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s;
        }

        .amount-card:hover {
            transform: translateY(-5px);
        }

        .amount-card .label {
            color: #6c757d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .amount-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
        }

        .amount-card.total .value { color: #667eea; }
        .amount-card.paid .value { color: #28a745; }
        .amount-card.pending .value { color: #dc3545; }

        /* Progress Section */
        .progress-section {
            padding: 0 30px 30px 30px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .progress-bar-container {
            background: #e9ecef;
            border-radius: 10px;
            height: 30px;
            overflow: hidden;
        }

        .progress-fill {
            background: linear-gradient(90deg, #28a745, #20c997);
            height: 100%;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 15px;
            color: white;
            font-weight: 600;
            transition: width 1s ease;
        }

        /* Student Info */
        .student-info {
            padding: 30px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .info-item {
            text-align: center;
        }

        .info-item .label {
            color: #6c757d;
            font-size: 0.85rem;
            margin-bottom: 5px;
        }

        .info-item .value {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
        }

        /* Payment History */
        .payment-history {
            padding: 30px;
            border-top: 1px solid #e9ecef;
        }

        .payment-history h4 {
            margin-bottom: 20px;
            color: #333;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
        }

        .history-table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #555;
        }

        .history-table td {
            padding: 12px;
            border-bottom: 1px solid #e9ecef;
        }

        /* Buttons */
        .action-buttons {
            padding: 30px;
            border-top: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        .btn-custom {
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back {
            background: #6c757d;
            color: white;
        }

        .btn-back:hover {
            background: #5a6268;
            transform: translateX(-3px);
            color: white;
        }

        .btn-print {
            background: #17a2b8;
            color: white;
        }

        .btn-print:hover {
            background: #138496;
            transform: translateY(-2px);
            color: white;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .fee-header h1 {
                font-size: 2rem;
            }
            
            .amount-card .value {
                font-size: 1.5rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-custom {
                justify-content: center;
            }
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
            }
            .action-buttons, .btn-back, .btn-print {
                display: none;
            }
            .status-banner {
                background: #28a745 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<div class="fee-container">
    <div class="container">
        
        <!-- Header -->
        <div class="fee-header">
            <h1><i class="fas fa-rupee-sign"></i> Fee Status</h1>
            <p>Track your hostel fee payment details</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="main-card">
                    
                    <!-- Status Banner -->
                    <div class="status-banner <?php echo $is_paid ? 'paid' : ''; ?>">
                        <div class="status-icon">
                            <?php if($is_paid): ?>
                                <i class="fas fa-check-circle"></i>
                            <?php else: ?>
                                <i class="fas fa-clock"></i>
                            <?php endif; ?>
                        </div>
                        <h2>
                            <?php if($is_paid): ?>
                                🎉 FULLY PAID
                            <?php elseif($pending_amount > 0 && $fee['paid_fee'] > 0): ?>
                                PARTIALLY PAID
                            <?php else: ?>
                                PENDING
                            <?php endif; ?>
                        </h2>
                        <p>
                            <?php if($is_paid): ?>
                                Thank you for completing your fee payment!
                            <?php elseif($pending_amount > 0 && $fee['paid_fee'] > 0): ?>
                                You have paid <?php echo number_format($fee['paid_fee']); ?> out of <?php echo number_format($fee['total_fee']); ?>
                            <?php else: ?>
                                Please complete your fee payment by the due date
                            <?php endif; ?>
                        </p>
                    </div>

                    <!-- Amount Cards -->
                    <div class="amount-grid">
                        <div class="amount-card total">
                            <div class="label">Total Fee</div>
                            <div class="value">₹ <?php echo number_format($fee['total_fee']); ?></div>
                        </div>
                        <div class="amount-card paid">
                            <div class="label">Paid Amount</div>
                            <div class="value">₹ <?php echo number_format($fee['paid_fee']); ?></div>
                        </div>
                        <div class="amount-card pending">
                            <div class="label">Pending Amount</div>
                            <div class="value">₹ <?php echo number_format($pending_amount); ?></div>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="progress-section">
                        <div class="progress-label">
                            <span>Payment Progress</span>
                            <span class="fw-bold"><?php echo round($payment_percentage, 1); ?>%</span>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-fill" style="width: <?php echo $payment_percentage; ?>%">
                                <?php if($payment_percentage > 20): ?>
                                    ₹ <?php echo number_format($fee['paid_fee']); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Student Information -->
                    <div class="student-info">
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="label">Student Name</div>
                                <div class="value"><?php echo htmlspecialchars($student['name'] ?? $student_name); ?></div>
                            </div>
                            <div class="info-item">
                                <div class="label">Student ID</div>
                                <div class="value"><?php echo htmlspecialchars($student_id); ?></div>
                            </div>
                            <div class="info-item">
                                <div class="label">Course</div>
                                <div class="value"><?php echo htmlspecialchars($student['course'] ?? 'B.Tech'); ?></div>
                            </div>
                            <div class="info-item">
                                <div class="label">Year</div>
                                <div class="value"><?php echo htmlspecialchars($student['year'] ?? '1st Year'); ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment History -->
                    <div class="payment-history">
                        <h4><i class="fas fa-history"></i> Payment History</h4>
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Transaction ID</th>
                                    <th>Amount</th>
                                    <th>Payment Mode</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Get payment history
                                $history_query = "SELECT * FROM payments WHERE student_id = ? ORDER BY payment_date DESC";
                                $stmt = mysqli_prepare($conn, $history_query);
                                mysqli_stmt_bind_param($stmt, "i", $student_id);
                                mysqli_stmt_execute($stmt);
                                $history_result = mysqli_stmt_get_result($stmt);
                                
                                if(mysqli_num_rows($history_result) > 0) {
                                    while($payment = mysqli_fetch_assoc($history_result)) {
                                        echo '<tr>';
                                        echo '<td>' . date('d M, Y', strtotime($payment['payment_date'])) . '</td>';
                                        echo '<td>' . htmlspecialchars($payment['transaction_id']) . '</td>';
                                        echo '<td>₹ ' . number_format($payment['amount']) . '</td>';
                                        echo '<td>' . htmlspecialchars($payment['payment_mode']) . '</td>';
                                        echo '<td><span class="badge bg-success">Success</span></td>';
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="5" class="text-center text-muted py-3">No payment history found</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <a href="dashboard.php" class="btn-custom btn-back">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                        <button onclick="window.print()" class="btn-custom btn-print">
                            <i class="fas fa-print"></i> Print Statement
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="text-center text-white mt-4">
            <p>© 2026 Hostel Management System | Developed by Priya Vyas</p>
        </footer>

    </div>
</div>

<script>
    // Animate progress bar on load
    window.addEventListener('load', function() {
        const progressFill = document.querySelector('.progress-fill');
        if(progressFill) {
            const width = progressFill.style.width;
            progressFill.style.width = '0%';
            setTimeout(() => {
                progressFill.style.width = width;
            }, 200);
        }
    });
</script>

</body>
</html>