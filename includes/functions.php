<?php
/**
 * Main Functions File
 * Student Result Management System
 */

require_once __DIR__ . '/../config/database.php';

class StudentManager {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Get all classes
     */
    public function getAllClasses() {
        $query = "SELECT * FROM classes ORDER BY class_name, section";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get all subjects
     */
    public function getAllSubjects() {
        $query = "SELECT * FROM subjects ORDER BY subject_name";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get subjects by class
     */
    public function getSubjectsByClass($classId) {
        $stmt = $this->db->prepare("
            SELECT s.* FROM subjects s 
            JOIN class_subjects cs ON s.id = cs.subject_id 
            WHERE cs.class_id = ? 
            ORDER BY s.subject_name
        ");
        $stmt->bind_param("i", $classId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Add new student
     */
    public function addStudent($data) {
        try {
            $this->db->getConnection()->begin_transaction();
            
            // Create user account if username provided
            $userId = null;
            if (!empty($data['username']) && !empty($data['password'])) {
                $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
                $stmt = $this->db->prepare("INSERT INTO users (username, password, role, full_name, email) VALUES (?, ?, 'student', ?, ?)");
                $stmt->bind_param("ssss", $data['username'], $hashedPassword, $data['full_name'], $data['email']);
                
                if (!$stmt->execute()) {
                    throw new Exception("Failed to create user account");
                }
                $userId = $this->db->getLastInsertId();
            }
            
            // Insert student record
            $stmt = $this->db->prepare("
                INSERT INTO students (user_id, roll_number, full_name, class_id, date_of_birth, gender, 
                father_name, mother_name, address, phone, email, admission_date) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->bind_param("issiissssss", 
                $userId,
                $data['roll_number'],
                $data['full_name'],
                $data['class_id'],
                $data['date_of_birth'],
                $data['gender'],
                $data['father_name'],
                $data['mother_name'],
                $data['address'],
                $data['phone'],
                $data['email'],
                $data['admission_date']
            );
            
            if ($stmt->execute()) {
                $this->db->getConnection()->commit();
                return [
                    'success' => true,
                    'message' => 'Student added successfully',
                    'student_id' => $this->db->getLastInsertId()
                ];
            } else {
                throw new Exception("Failed to add student");
            }
        } catch (Exception $e) {
            $this->db->getConnection()->rollback();
            return [
                'success' => false,
                'message' => 'Error adding student: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Update student
     */
    public function updateStudent($studentId, $data) {
        try {
            $stmt = $this->db->prepare("
                UPDATE students SET 
                full_name = ?, class_id = ?, date_of_birth = ?, gender = ?,
                father_name = ?, mother_name = ?, address = ?, phone = ?, email = ?,
                updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            
            $stmt->bind_param("siisssssi",
                $data['full_name'],
                $data['class_id'],
                $data['date_of_birth'],
                $data['gender'],
                $data['father_name'],
                $data['mother_name'],
                $data['address'],
                $data['phone'],
                $data['email'],
                $studentId
            );
            
            if ($stmt->execute()) {
                return [
                    'success' => true,
                    'message' => 'Student updated successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to update student'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error updating student: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Delete student
     */
    public function deleteStudent($studentId) {
        try {
            $this->db->getConnection()->begin_transaction();
            
            // Get user_id before deleting student
            $stmt = $this->db->prepare("SELECT user_id FROM students WHERE id = ?");
            $stmt->bind_param("i", $studentId);
            $stmt->execute();
            $result = $stmt->get_result();
            $student = $result->fetch_assoc();
            
            // Delete student (results will be deleted due to CASCADE)
            $stmt = $this->db->prepare("DELETE FROM students WHERE id = ?");
            $stmt->bind_param("i", $studentId);
            
            if ($stmt->execute()) {
                // Delete user account if exists
                if ($student['user_id']) {
                    $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
                    $stmt->bind_param("i", $student['user_id']);
                    $stmt->execute();
                }
                
                $this->db->getConnection()->commit();
                return [
                    'success' => true,
                    'message' => 'Student deleted successfully'
                ];
            } else {
                throw new Exception("Failed to delete student");
            }
        } catch (Exception $e) {
            $this->db->getConnection()->rollback();
            return [
                'success' => false,
                'message' => 'Error deleting student: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Get all students with class info
     */
    public function getAllStudents($limit = null, $offset = 0) {
        $query = "SELECT 
            s.id,
            s.roll_number,
            s.full_name,
            c.class_name,
            c.section,
            c.academic_year,
            s.date_of_birth,
            s.gender,
            s.father_name,
            s.mother_name,
            s.address,
            s.phone,
            s.email,
            s.admission_date,
            s.is_active,
            u.username
        FROM students s
        JOIN classes c ON s.class_id = c.id
        LEFT JOIN users u ON s.user_id = u.id
        WHERE s.is_active = 1 
        ORDER BY s.full_name";
        
        if ($limit) {
            $query .= " LIMIT $limit OFFSET $offset";
        }
        
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get student by ID
     */
    public function getStudentById($studentId) {
        $stmt = $this->db->prepare("SELECT 
            s.id,
            s.roll_number,
            s.full_name,
            c.class_name,
            c.section,
            c.academic_year,
            s.date_of_birth,
            s.gender,
            s.father_name,
            s.mother_name,
            s.address,
            s.phone,
            s.email,
            s.admission_date,
            s.is_active,
            u.username
        FROM students s
        JOIN classes c ON s.class_id = c.id
        LEFT JOIN users u ON s.user_id = u.id
        WHERE s.id = ?");
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    /**
     * Get student by roll number
     */
    public function getStudentByRoll($rollNumber) {
        $stmt = $this->db->prepare("SELECT 
            s.id,
            s.roll_number,
            s.full_name,
            c.class_name,
            c.section,
            c.academic_year,
            s.date_of_birth,
            s.gender,
            s.father_name,
            s.mother_name,
            s.address,
            s.phone,
            s.email,
            s.admission_date,
            s.is_active,
            u.username
        FROM students s
        JOIN classes c ON s.class_id = c.id
        LEFT JOIN users u ON s.user_id = u.id
        WHERE s.roll_number = ?");
        $stmt->bind_param("s", $rollNumber);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    /**
     * Get student by user ID
     */
    public function getStudentByUserId($userId) {
        $stmt = $this->db->prepare("
            SELECT s.*, c.class_name, c.section, c.academic_year 
            FROM students s 
            JOIN classes c ON s.class_id = c.id 
            WHERE s.user_id = ?
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    /**
     * Search students
     */
    public function searchStudents($searchTerm) {
        $searchTerm = '%' . $this->db->escapeString($searchTerm) . '%';
        $stmt = $this->db->prepare("
            SELECT 
                s.id,
                s.roll_number,
                s.full_name,
                c.class_name,
                c.section,
                c.academic_year,
                s.date_of_birth,
                s.gender,
                s.father_name,
                s.mother_name,
                s.address,
                s.phone,
                s.email,
                s.admission_date,
                s.is_active,
                u.username
            FROM students s
            JOIN classes c ON s.class_id = c.id
            LEFT JOIN users u ON s.user_id = u.id
            WHERE (s.full_name LIKE ? OR s.roll_number LIKE ? OR c.class_name LIKE ?) 
            AND s.is_active = 1 
            ORDER BY s.full_name
        ");
        $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

class ResultManager {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Calculate grade from percentage
     */
    private function calculateGrade($percentage) {
        if ($percentage >= 90) return 'A+';
        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B';
        if ($percentage >= 60) return 'C';
        if ($percentage >= 50) return 'D';
        return 'F';
    }
    
    /**
     * Add calculated fields to result data
     */
    private function enhanceResultData($results) {
        if (empty($results)) return $results;
        
        foreach ($results as &$result) {
            // Calculate percentage
            $result['percentage'] = round(($result['marks_obtained'] / $result['max_marks']) * 100, 2);
            // Calculate grade
            $result['grade'] = $this->calculateGrade($result['percentage']);
        }
        
        return $results;
    }
    
    /**
     * Add result
     */
    public function addResult($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO results (student_id, subject_id, exam_type, marks_obtained, max_marks, 
                exam_date, academic_year, semester, remarks, created_by) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->bind_param("iisddsssi",
                $data['student_id'],
                $data['subject_id'],
                $data['exam_type'],
                $data['marks_obtained'],
                $data['max_marks'],
                $data['exam_date'],
                $data['academic_year'],
                $data['semester'],
                $data['remarks'],
                $data['created_by']
            );
            
            if ($stmt->execute()) {
                return [
                    'success' => true,
                    'message' => 'Result added successfully',
                    'result_id' => $this->db->getLastInsertId()
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to add result'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error adding result: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Update result
     */
    public function updateResult($resultId, $data) {
        try {
            $stmt = $this->db->prepare("
                UPDATE results SET 
                marks_obtained = ?, max_marks = ?, exam_date = ?, remarks = ?,
                updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            
            $stmt->bind_param("ddssi",
                $data['marks_obtained'],
                $data['max_marks'],
                $data['exam_date'],
                $data['remarks'],
                $resultId
            );
            
            if ($stmt->execute()) {
                return [
                    'success' => true,
                    'message' => 'Result updated successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to update result'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error updating result: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Delete result
     */
    public function deleteResult($resultId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM results WHERE id = ?");
            $stmt->bind_param("i", $resultId);
            
            if ($stmt->execute()) {
                return [
                    'success' => true,
                    'message' => 'Result deleted successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to delete result'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error deleting result: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Get results by student
     */
    public function getResultsByStudent($studentId, $academicYear = null, $semester = null) {
        $query = "SELECT 
            r.id,
            s.roll_number,
            s.full_name AS student_name,
            c.class_name,
            c.section,
            sub.subject_name,
            sub.subject_code,
            r.exam_type,
            r.marks_obtained,
            r.max_marks,
            r.exam_date,
            r.academic_year,
            r.semester,
            r.remarks
        FROM results r
        JOIN students s ON r.student_id = s.id
        JOIN classes c ON s.class_id = c.id
        JOIN subjects sub ON r.subject_id = sub.id
        WHERE s.id = ?";
        
        $params = [$studentId];
        $types = "i";
        
        if ($academicYear) {
            $query .= " AND r.academic_year = ?";
            $params[] = $academicYear;
            $types .= "s";
        }
        
        if ($semester) {
            $query .= " AND r.semester = ?";
            $params[] = $semester;
            $types .= "s";
        }
        
        $query .= " ORDER BY sub.subject_name, r.exam_type";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $results = $result->fetch_all(MYSQLI_ASSOC);
        
        // Add calculated percentage and grade
        return $this->enhanceResultData($results);
    }
    
    /**
     * Get all results with filters
     */
    public function getAllResults($filters = []) {
        $query = "SELECT 
            r.id,
            s.roll_number,
            s.full_name AS student_name,
            c.class_name,
            c.section,
            sub.subject_name,
            sub.subject_code,
            r.exam_type,
            r.marks_obtained,
            r.max_marks,
            r.exam_date,
            r.academic_year,
            r.semester,
            r.remarks
        FROM results r
        JOIN students s ON r.student_id = s.id
        JOIN classes c ON s.class_id = c.id
        JOIN subjects sub ON r.subject_id = sub.id
        WHERE 1=1";
        
        $params = [];
        $types = "";
        
        if (!empty($filters['class_id'])) {
            $query .= " AND s.class_id = ?";
            $params[] = $filters['class_id'];
            $types .= "i";
        }
        
        if (!empty($filters['subject_id'])) {
            $query .= " AND r.subject_id = ?";
            $params[] = $filters['subject_id'];
            $types .= "i";
        }
        
        if (!empty($filters['exam_type'])) {
            $query .= " AND r.exam_type = ?";
            $params[] = $filters['exam_type'];
            $types .= "s";
        }
        
        if (!empty($filters['academic_year'])) {
            $query .= " AND r.academic_year = ?";
            $params[] = $filters['academic_year'];
            $types .= "s";
        }
        
        $query .= " ORDER BY s.full_name, sub.subject_name";
        
        if (!empty($params)) {
            $stmt = $this->db->prepare($query);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $this->db->query($query);
        }
        
        $results = $result->fetch_all(MYSQLI_ASSOC);
        
        // Add calculated percentage and grade
        return $this->enhanceResultData($results);
    }
    
    /**
     * Get student summary
     */
    public function getStudentSummary($studentId, $academicYear, $semester = null) {
        $query = "
            SELECT 
                COUNT(*) as total_subjects,
                AVG(marks_obtained) as average_marks,
                SUM(marks_obtained) as total_marks,
                SUM(max_marks) as total_max_marks,
                ROUND(AVG((marks_obtained / max_marks) * 100), 2) as percentage
            FROM results 
            WHERE student_id = ? AND academic_year = ?
        ";
        
        $params = [$studentId, $academicYear];
        $types = "is";
        
        if ($semester) {
            $query .= " AND semester = ?";
            $params[] = $semester;
            $types .= "s";
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}

// Utility functions
function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

function formatDate($date, $format = 'd/m/Y') {
    return date($format, strtotime($date));
}

function calculateGrade($percentage) {
    if ($percentage >= 90) return 'A+';
    if ($percentage >= 80) return 'A';
    if ($percentage >= 70) return 'B';
    if ($percentage >= 60) return 'C';
    if ($percentage >= 50) return 'D';
    return 'F';
}

function getGradeColor($grade) {
    switch ($grade) {
        case 'A+': return '#28a745';
        case 'A': return '#20c997';
        case 'B': return '#17a2b8';
        case 'C': return '#ffc107';
        case 'D': return '#fd7e14';
        case 'F': return '#dc3545';
        default: return '#6c757d';
    }
}
?>

