<?php
/**
 * Database Configuration File
 * Student Result Management System
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'student_result_system');

// Base URL configuration - Update this to match your project path
// For example: if your project is at http://localhost/student-result-system, set it to '/student-result-system'
// If it's at http://localhost/, leave it empty or set to '/'
define('BASE_URL', '');
define('BASE_PATH', dirname(dirname(__FILE__)));

// Create database connection
class Database {
    private $host = DB_HOST;
    private $username = DB_USERNAME;
    private $password = DB_PASSWORD;
    private $database = DB_NAME;
    private $connection;
    
    public function __construct() {
        $this->connect();
    }
    
    private function connect() {
        try {
            $this->connection = new mysqli($this->host, $this->username, $this->password, $this->database);
            
            if ($this->connection->connect_error) {
                throw new Exception("Connection failed: " . $this->connection->connect_error);
            }
            
            // Set charset to utf8
            $this->connection->set_charset("utf8");
            
        } catch (Exception $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function close() {
        if ($this->connection) {
            $this->connection->close();
        }
    }
    
    // Prepare statement method
    public function prepare($query) {
        return $this->connection->prepare($query);
    }
    
    // Execute query method
    public function query($query) {
        return $this->connection->query($query);
    }
    
    // Get last insert ID
    public function getLastInsertId() {
        return $this->connection->insert_id;
    }
    
    // Escape string method
    public function escapeString($string) {
        return $this->connection->real_escape_string($string);
    }
    
    // Get affected rows
    public function getAffectedRows() {
        return $this->connection->affected_rows;
    }
}

// Create global database instance
$database = new Database();
$db = $database->getConnection();

// Function to get database connection
function getDB() {
    global $database;
    return $database;
}
?>

