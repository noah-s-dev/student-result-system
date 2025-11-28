<?php
/**
 * Admin Dashboard
 * Student Result Management System
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

$studentManager = new StudentManager();
$resultManager = new ResultManager();

// Get dashboard statistics
$totalStudents = count($studentManager->getAllStudents());
$totalClasses = count($studentManager->getAllClasses());
$totalSubjects = count($studentManager->getAllSubjects());

// Get recent results
$recentResults = $resultManager->getAllResults();
$totalResults = count($recentResults);

// Get current user
$currentUser = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Student Result Management System</title>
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
                    <i class="fas fa-graduation-cap me-2"></i>
                    SRMS Admin
                </div>
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="students.php">
                            <i class="fas fa-users"></i>
                            Students
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="results.php">
                            <i class="fas fa-chart-bar"></i>
                            Results
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="classes.php">
                            <i class="fas fa-school"></i>
                            Classes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="subjects.php">
                            <i class="fas fa-book"></i>
                            Subjects
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">
                            <i class="fas fa-file-alt"></i>
                            Reports
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link" href="profile.php">
                            <i class="fas fa-user-cog"></i>
                            Profile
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
                        <span class="me-3">Welcome, <?php echo htmlspecialchars($currentUser['full_name']); ?></span>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user-cog me-2"></i>Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="content-area">
                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="stats-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="stats-number"><?php echo $totalStudents; ?></div>
                                        <div class="stats-label">Total Students</div>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="stats-card success">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="stats-number"><?php echo $totalClasses; ?></div>
                                        <div class="stats-label">Total Classes</div>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-school"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="stats-card warning">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="stats-number"><?php echo $totalSubjects; ?></div>
                                        <div class="stats-label">Total Subjects</div>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-book"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="stats-card danger">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="stats-number"><?php echo $totalResults; ?></div>
                                        <div class="stats-label">Total Results</div>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-chart-bar"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-2">
                                            <a href="students.php?action=add" class="btn btn-primary w-100">
                                                <i class="fas fa-user-plus me-2"></i>Add Student
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="results.php?action=add" class="btn btn-success w-100">
                                                <i class="fas fa-plus me-2"></i>Add Result
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="students.php" class="btn btn-info w-100">
                                                <i class="fas fa-search me-2"></i>View Students
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="reports.php" class="btn btn-warning w-100">
                                                <i class="fas fa-file-alt me-2"></i>Generate Report
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Recent Results</h5>
                                    <a href="results.php" class="btn btn-sm btn-outline-primary">View All</a>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($recentResults)): ?>
                                        <div class="text-center py-4">
                                            <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No results found. Start by adding some student results.</p>
                                            <a href="results.php?action=add" class="btn btn-primary">Add First Result</a>
                                        </div>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Student</th>
                                                        <th>Subject</th>
                                                        <th>Marks</th>
                                                        <th>Grade</th>
                                                        <th>Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $displayResults = array_slice($recentResults, 0, 5);
                                                    foreach ($displayResults as $result): 
                                                    ?>
                                                        <tr>
                                                            <td>
                                                                <strong><?php echo htmlspecialchars($result['student_name']); ?></strong><br>
                                                                <small class="text-muted"><?php echo htmlspecialchars($result['roll_number']); ?></small>
                                                            </td>
                                                            <td><?php echo htmlspecialchars($result['subject_name']); ?></td>
                                                            <td>
                                                                <?php echo $result['marks_obtained']; ?>/<?php echo $result['max_marks']; ?>
                                                                <small class="text-muted">(<?php echo $result['percentage']; ?>%)</small>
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
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>System Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Current Academic Year:</strong><br>
                                        <span class="text-muted">2024-25</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Current Semester:</strong><br>
                                        <span class="text-muted">First</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Last Login:</strong><br>
                                        <span class="text-muted"><?php echo date('d/m/Y H:i'); ?></span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>System Status:</strong><br>
                                        <span class="badge bg-success">Online</span>
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Grade Distribution</h5>
                                </div>
                                <div class="card-body">
                                    <?php
                                    // Calculate grade distribution
                                    $gradeCount = ['A+' => 0, 'A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'F' => 0];
                                    foreach ($recentResults as $result) {
                                        if (isset($gradeCount[$result['grade']])) {
                                            $gradeCount[$result['grade']]++;
                                        }
                                    }
                                    $totalGrades = array_sum($gradeCount);
                                    ?>
                                    
                                    <?php if ($totalGrades > 0): ?>
                                        <?php foreach ($gradeCount as $grade => $count): ?>
                                            <?php if ($count > 0): ?>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="badge grade-badge" style="background-color: <?php echo getGradeColor($grade); ?>">
                                                        <?php echo $grade; ?>
                                                    </span>
                                                    <span><?php echo $count; ?> (<?php echo round(($count / $totalGrades) * 100, 1); ?>%)</span>
                                                </div>
                                                <div class="progress mb-3" style="height: 6px;">
                                                    <div class="progress-bar" style="width: <?php echo ($count / $totalGrades) * 100; ?>%; background-color: <?php echo getGradeColor($grade); ?>"></div>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-muted text-center">No grade data available</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });

        // Auto-refresh dashboard every 5 minutes
        setTimeout(function() {
            location.reload();
        }, 300000);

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

