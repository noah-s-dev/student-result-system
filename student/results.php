<?php
/**
 * Student Results View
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

// Get filter parameters
$academicYear = isset($_GET['academic_year']) ? $_GET['academic_year'] : '2024-25';
$semester = isset($_GET['semester']) ? $_GET['semester'] : '';
$examType = isset($_GET['exam_type']) ? $_GET['exam_type'] : '';

// Get student results with filters
$results = $resultManager->getResultsByStudent($student['id'], $academicYear, $semester);

// Filter by exam type if specified
if ($examType) {
    $results = array_filter($results, function($result) use ($examType) {
        return $result['exam_type'] === $examType;
    });
}

// Get summary
$summary = $resultManager->getStudentSummary($student['id'], $academicYear, $semester);

// Group results by exam type
$resultsByExam = [];
foreach ($results as $result) {
    $resultsByExam[$result['exam_type']][] = $result;
}

// Get available exam types for filter
$examTypes = array_unique(array_column($results, 'exam_type'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Results - <?php echo htmlspecialchars($student['full_name']); ?></title>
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
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="results.php">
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
                        <h4 class="mb-0 ms-2 d-inline">My Results</h4>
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
                    <!-- Filters -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Results</h6>
                                </div>
                                <div class="card-body">
                                    <form method="GET" action="">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="academic_year" class="form-label">Academic Year</label>
                                                <select class="form-select" id="academic_year" name="academic_year">
                                                    <option value="2024-25" <?php echo $academicYear === '2024-25' ? 'selected' : ''; ?>>2024-25</option>
                                                    <option value="2023-24" <?php echo $academicYear === '2023-24' ? 'selected' : ''; ?>>2023-24</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="semester" class="form-label">Semester</label>
                                                <select class="form-select" id="semester" name="semester">
                                                    <option value="">All Semesters</option>
                                                    <option value="First" <?php echo $semester === 'First' ? 'selected' : ''; ?>>First</option>
                                                    <option value="Second" <?php echo $semester === 'Second' ? 'selected' : ''; ?>>Second</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="exam_type" class="form-label">Exam Type</label>
                                                <select class="form-select" id="exam_type" name="exam_type">
                                                    <option value="">All Exams</option>
                                                    <?php foreach ($examTypes as $type): ?>
                                                        <option value="<?php echo htmlspecialchars($type); ?>" <?php echo $examType === $type ? 'selected' : ''; ?>>
                                                            <?php echo ucfirst(htmlspecialchars($type)); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search me-2"></i>Filter Results
                                        </button>
                                        <a href="results.php" class="btn btn-outline-secondary">
                                            <i class="fas fa-times me-2"></i>Clear Filters
                                        </a>
                                        <a href="print_results.php?<?php echo http_build_query($_GET); ?>" target="_blank" class="btn btn-outline-success">
                                            <i class="fas fa-print me-2"></i>Print Results
                                        </a>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Summary Statistics -->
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

                    <!-- Results Display -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-chart-bar me-2"></i>
                                        Examination Results
                                        <?php if ($academicYear): ?>
                                            - <?php echo htmlspecialchars($academicYear); ?>
                                        <?php endif; ?>
                                        <?php if ($semester): ?>
                                            (<?php echo htmlspecialchars($semester); ?> Semester)
                                        <?php endif; ?>
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($results)): ?>
                                        <div class="text-center py-5">
                                            <i class="fas fa-chart-bar fa-4x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Results Available</h5>
                                            <p class="text-muted">
                                                <?php if ($examType || $semester): ?>
                                                    No results found for the selected filters. Try adjusting your filter criteria.
                                                <?php else: ?>
                                                    Your exam results will appear here once they are published by the administration.
                                                <?php endif; ?>
                                            </p>
                                            <?php if ($examType || $semester): ?>
                                                <a href="results.php" class="btn btn-primary">View All Results</a>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($resultsByExam as $examTypeKey => $examResults): ?>
                                            <div class="mb-4">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h6 class="text-primary mb-0">
                                                        <i class="fas fa-clipboard-list me-2"></i>
                                                        <?php echo ucfirst(htmlspecialchars($examTypeKey)); ?> Examination
                                                    </h6>
                                                    <div>
                                                        <?php
                                                        $examTotal = array_sum(array_column($examResults, 'marks_obtained'));
                                                        $examMaxTotal = array_sum(array_column($examResults, 'max_marks'));
                                                        $examPercentage = $examMaxTotal > 0 ? round(($examTotal / $examMaxTotal) * 100, 2) : 0;
                                                        ?>
                                                        <span class="badge bg-primary">
                                                            Total: <?php echo $examTotal; ?>/<?php echo $examMaxTotal; ?> (<?php echo $examPercentage; ?>%)
                                                        </span>
                                                        <span class="badge grade-badge ms-2" style="background-color: <?php echo getGradeColor(calculateGrade($examPercentage)); ?>">
                                                            Grade: <?php echo calculateGrade($examPercentage); ?>
                                                        </span>
                                                    </div>
                                                </div>
                                                
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>Subject</th>
                                                                <th>Marks Obtained</th>
                                                                <th>Max Marks</th>
                                                                <th>Percentage</th>
                                                                <th>Grade</th>
                                                                <th>Exam Date</th>
                                                                <th>Remarks</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($examResults as $result): ?>
                                                                <tr>
                                                                    <td>
                                                                        <strong><?php echo htmlspecialchars($result['subject_name']); ?></strong><br>
                                                                        <small class="text-muted"><?php echo htmlspecialchars($result['subject_code']); ?></small>
                                                                    </td>
                                                                    <td class="fw-bold text-primary"><?php echo $result['marks_obtained']; ?></td>
                                                                    <td><?php echo $result['max_marks']; ?></td>
                                                                    <td>
                                                                        <div class="d-flex align-items-center">
                                                                            <span class="me-2 fw-bold"><?php echo $result['percentage']; ?>%</span>
                                                                            <div class="progress flex-grow-1" style="height: 8px; width: 60px;">
                                                                                <div class="progress-bar" 
                                                                                     style="width: <?php echo $result['percentage']; ?>%; background-color: <?php echo getGradeColor($result['grade']); ?>">
                                                                                </div>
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
                                                                    <td>
                                                                        <?php echo $result['remarks'] ? htmlspecialchars($result['remarks']) : '-'; ?>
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

                    <!-- Performance Analysis -->
                    <?php if (!empty($results)): ?>
                    <div class="row mt-4">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Performance Analysis</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="performanceChart" width="400" height="150"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-trophy me-2"></i>Performance Summary</h5>
                                </div>
                                <div class="card-body">
                                    <?php
                                    $highestMark = max(array_column($results, 'percentage'));
                                    $lowestMark = min(array_column($results, 'percentage'));
                                    $subjectCount = count($results);
                                    ?>
                                    
                                    <div class="mb-3">
                                        <strong>Highest Score:</strong><br>
                                        <span class="text-success fs-4"><?php echo $highestMark; ?>%</span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>Lowest Score:</strong><br>
                                        <span class="text-danger fs-4"><?php echo $lowestMark; ?>%</span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>Subjects Evaluated:</strong><br>
                                        <span class="text-primary fs-4"><?php echo $subjectCount; ?></span>
                                    </div>
                                    
                                    <?php if ($summary): ?>
                                    <div class="mb-3">
                                        <strong>Overall Performance:</strong><br>
                                        <div class="progress mt-2" style="height: 20px;">
                                            <div class="progress-bar" 
                                                 style="width: <?php echo $summary['percentage']; ?>%; background-color: <?php echo getGradeColor(calculateGrade($summary['percentage'])); ?>">
                                                <?php echo $summary['percentage']; ?>%
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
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
            type: 'line',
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
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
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
                                return 'Score: ' + context.parsed.y + '%';
                            }
                        }
                    }
                }
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>

