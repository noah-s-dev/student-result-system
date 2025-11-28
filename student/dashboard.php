<?php
/**
 * Student Dashboard
 * Student Result Management System
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require student access
requireStudent();

$studentManager = new StudentManager();
$resultManager = new ResultManager();

// Get current user and student info
$currentUser = getCurrentUser();
$student = $studentManager->getStudentByUserId($currentUser['id']);

if (!$student) {
    header('Location: ../index.php?error=student_not_found');
    exit();
}

// Get student results
$results = $resultManager->getResultsByStudent($student['id']);
$summary = $resultManager->getStudentSummary($student['id'], '2024-25', 'First');

// Group results by exam type
$resultsByExam = [];
foreach ($results as $result) {
    $resultsByExam[$result['exam_type']][] = $result;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - <?php echo htmlspecialchars($student['full_name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid dashboard-container">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar">
                <div class="navbar-brand">
                    <i class="fas fa-user-graduate me-2"></i>
                    SRMS Student
                </div>
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="results.php">
                            <i class="fas fa-chart-bar"></i>
                            My Results
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">
                            <i class="fas fa-user"></i>
                            My Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="print_results.php" target="_blank">
                            <i class="fas fa-print"></i>
                            Print Results
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link" href="change_password.php">
                            <i class="fas fa-key"></i>
                            Change Password
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 main-content">
                <!-- Top Navigation -->
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <div>
                        <button class="btn btn-outline-secondary d-md-none" id="sidebarToggle">
                            <i class="fas fa-bars"></i>
                        </button>
                        <h4 class="mb-0 ms-2 d-inline">Dashboard</h4>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="me-3">Welcome, <?php echo htmlspecialchars($student['full_name']); ?></span>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="change_password.php"><i class="fas fa-key me-2"></i>Change Password</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="content-area">
                    <!-- Student Info Card -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Student Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td><strong>Name:</strong></td>
                                                    <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Roll Number:</strong></td>
                                                    <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Class:</strong></td>
                                                    <td><?php echo htmlspecialchars($student['class_name'] . ' - ' . $student['section']); ?></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td><strong>Academic Year:</strong></td>
                                                    <td><?php echo htmlspecialchars($student['academic_year']); ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Email:</strong></td>
                                                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Phone:</strong></td>
                                                    <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Academic Summary -->
                    <?php if ($summary && $summary['total_subjects'] > 0): ?>
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="stats-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="stats-number"><?php echo $summary['total_subjects']; ?></div>
                                        <div class="stats-label">Subjects</div>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-book"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="stats-card success">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="stats-number"><?php echo round($summary['average_marks'], 1); ?></div>
                                        <div class="stats-label">Average Marks</div>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="stats-card warning">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="stats-number"><?php echo $summary['percentage']; ?>%</div>
                                        <div class="stats-label">Percentage</div>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-percentage"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="stats-card" style="background: linear-gradient(135deg, <?php echo getGradeColor(calculateGrade($summary['percentage'])); ?>, <?php echo getGradeColor(calculateGrade($summary['percentage'])); ?>dd);">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="stats-number"><?php echo calculateGrade($summary['percentage']); ?></div>
                                        <div class="stats-label">Overall Grade</div>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-medal"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Recent Results -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Recent Results</h5>
                                    <div>
                                        <a href="results.php" class="btn btn-sm btn-outline-primary me-2">View All</a>
                                        <a href="print_results.php" target="_blank" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-print me-1"></i>Print
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($results)): ?>
                                        <div class="text-center py-5">
                                            <i class="fas fa-chart-bar fa-4x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Results Available</h5>
                                            <p class="text-muted">Your exam results will appear here once they are published by the administration.</p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($resultsByExam as $examType => $examResults): ?>
                                            <div class="mb-4">
                                                <h6 class="text-primary mb-3">
                                                    <i class="fas fa-clipboard-list me-2"></i>
                                                    <?php echo ucfirst($examType); ?> Examination
                                                </h6>
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>Subject</th>
                                                                <th>Marks Obtained</th>
                                                                <th>Max Marks</th>
                                                                <th>Percentage</th>
                                                                <th>Grade</th>
                                                                <th>Date</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($examResults as $result): ?>
                                                                <tr>
                                                                    <td>
                                                                        <strong><?php echo htmlspecialchars($result['subject_name']); ?></strong><br>
                                                                        <small class="text-muted"><?php echo htmlspecialchars($result['subject_code']); ?></small>
                                                                    </td>
                                                                    <td class="fw-bold"><?php echo $result['marks_obtained']; ?></td>
                                                                    <td><?php echo $result['max_marks']; ?></td>
                                                                    <td>
                                                                        <div class="d-flex align-items-center">
                                                                            <span class="me-2"><?php echo $result['percentage']; ?>%</span>
                                                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                                                <div class="progress-bar" style="width: <?php echo $result['percentage']; ?>%; background-color: <?php echo getGradeColor($result['grade']); ?>"></div>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <span class="badge grade-badge" style="background-color: <?php echo getGradeColor($result['grade']); ?>">
                                                                            <?php echo $result['grade']; ?>
                                                                        </span>
                                                                    </td>
                                                                    <td>
                                                                        <?php echo $result['exam_date'] ? formatDate($result['exam_date']) : 'N/A'; ?>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Performance Chart -->
                    <?php if (!empty($results)): ?>
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Performance Overview</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="performanceChart" width="400" height="100"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });

        // Performance Chart
        <?php if (!empty($results)): ?>
        const ctx = document.getElementById('performanceChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    <?php foreach ($results as $result): ?>
                        '<?php echo addslashes($result['subject_name']); ?>',
                    <?php endforeach; ?>
                ],
                datasets: [{
                    label: 'Percentage',
                    data: [
                        <?php foreach ($results as $result): ?>
                            <?php echo $result['percentage']; ?>,
                        <?php endforeach; ?>
                    ],
                    backgroundColor: [
                        <?php foreach ($results as $result): ?>
                            '<?php echo getGradeColor($result['grade']); ?>',
                        <?php endforeach; ?>
                    ],
                    borderColor: [
                        <?php foreach ($results as $result): ?>
                            '<?php echo getGradeColor($result['grade']); ?>',
                        <?php endforeach; ?>
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Percentage: ' + context.parsed.y + '%';
                            }
                        }
                    }
                }
            }
        });
        <?php endif; ?>

        // Add fade-in animation to cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card, .stats-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('fade-in');
                }, index * 100);
            });
        });
    </script>
</body>
</html>

