# Student Result Management System

A comprehensive web-based application for managing student academic records, results, and administrative tasks in educational institutions.

## 🚀 Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5.1.3
- **Icons**: Font Awesome 6.0
- **Authentication**: PHP Sessions with bcrypt password hashing
- **Server**: Apache/Nginx (XAMPP/WAMP/LAMP)

## 📋 Project Overview

The Student Result Management System is designed to streamline academic record management for educational institutions. It provides separate interfaces for administrators and students, enabling efficient management of student information, class structures, subject assignments, and result processing.

## ✨ Key Features

### For Administrators
- **Student Management**: Add, edit, and manage student records
- **Class Management**: Organize students into classes and sections
- **Subject Management**: Define and assign subjects to classes
- **Result Management**: Enter and manage student academic results
- **Reporting**: Generate comprehensive academic reports
- **User Management**: Manage user accounts and permissions

### For Students
- **Result Viewing**: Access personal academic results
- **Profile Management**: View and update personal information
- **Result Printing**: Print official result documents
- **Password Management**: Change account passwords securely

### Security Features
- Role-based access control (Admin/Student)
- Secure password hashing using bcrypt
- Session-based authentication
- Input validation and sanitization
- SQL injection prevention

## 👥 User Roles

### Administrator
- Full system access and control
- Manage all student records and academic data
- Generate reports and analytics
- System configuration and maintenance

### Student
- Access to personal academic records
- View individual results and grades
- Update personal profile information
- Print official documents

## 📁 Project Structure

```
student_result_system/
├── admin/                     # Administrator portal
│   ├── dashboard.php         # Admin dashboard
│   ├── students.php          # Student management
│   ├── classes.php           # Class management
│   ├── subjects.php          # Subject management
│   ├── results.php           # Result management
│   ├── reports.php           # Reporting system
│   └── profile.php           # Admin profile
├── student/                   # Student portal
│   ├── dashboard.php         # Student dashboard
│   ├── results.php           # View results
│   ├── profile.php           # Student profile
│   ├── print_results.php     # Print results
│   └── change_password.php   # Password management
├── assets/                    # Static assets
│   ├── css/
│   │   └── style.css         # Custom styles
│   ├── js/
│   └── images/
├── config/                    # Configuration files
│   └── database.php          # Database connection and base URL
├── .htaccess                  # Apache URL rewrite rules
├── includes/                  # PHP includes
│   ├── auth.php              # Authentication logic
│   └── functions.php         # Core functions
├── sql/                       # Database files
│   └── database_setup.sql    # Database schema and data
├── index.php                  # Login page
└── README.md                  # Project documentation
```

## 🛠️ Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP/WAMP/LAMP stack (recommended)

### Installation Steps

1. **Extract Project Files**
   - Extract the project to your web server directory
   - For XAMPP: `C:\xampp\htdocs\student-result-system\`
   - For WAMP: `C:\wamp64\www\student-result-system\`
   - For LAMP: `/var/www/html/student-result-system/`

2. **Configure Database Connection**
   - Edit `config/database.php`
   - Update database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USERNAME', 'root');
   define('DB_PASSWORD', '');
   define('DB_NAME', 'student_result_system');
   ```

3. **Configure Base URL (Optional)**
   - If your project is in a subdirectory (e.g., `http://localhost/student-result-system`), update `BASE_URL` in `config/database.php`:
   ```php
   define('BASE_URL', '/student-result-system');
   ```
   - If your project is in the root directory (e.g., `http://localhost/`), leave it empty:
   ```php
   define('BASE_URL', '');
   ```

4. **Setup Database**
   - Import the SQL file: `sql/database_setup.sql`
   - Use phpMyAdmin or MySQL command line to import the database

5. **Configure Apache Server**
   - Ensure Apache's `mod_rewrite` module is enabled
   - The included `.htaccess` file will handle URL redirects automatically
   - The `.htaccess` file ensures redirects use `http://localhost/project_name` (without port 8080)

6. **Access the Application**
   - Open your browser and navigate to:
   - `http://localhost/student-result-system/` (if in subdirectory)
   - `http://localhost/` (if in root directory)
   - **Note**: The application will automatically redirect from `http://localhost:8080/project_name` to `http://localhost/project_name` if needed

### Default Login Credentials

**Administrator:**
- Username: `admin`
- Password: `admin123`

**Sample Students:**
- Username: `student001` to `student004`
- Password: `admin123`

## 📖 Usage

### For Administrators

1. **Login**: Access the system using admin credentials
2. **Dashboard**: View system overview and quick statistics
3. **Student Management**: Add new students, edit existing records
4. **Class Management**: Create and manage class structures
5. **Result Entry**: Enter and manage student academic results
6. **Reports**: Generate comprehensive academic reports

### For Students

1. **Login**: Access using student credentials
2. **Dashboard**: View personal academic overview
3. **Results**: Check individual subject results and grades
4. **Profile**: Update personal information
5. **Print Results**: Generate printable result documents

### URL Configuration

The project is configured to work with `http://localhost/project_name` format. If you encounter redirects to `http://localhost:8080/project_name`, the included `.htaccess` file will automatically handle the correction. 

**Important Notes:**
- The `.htaccess` file automatically removes port numbers from redirects
- All internal redirects use relative paths, ensuring compatibility
- If using a custom port, update your Apache/Nginx configuration instead of modifying redirects

### Security Best Practices

- Change default passwords immediately after installation
- Regularly backup the database
- Keep PHP and MySQL versions updated
- Use HTTPS in production environments
- Implement proper firewall rules
- The `.htaccess` file includes security headers and file protection

## 🎯 Intended Use

This Student Result Management System is designed for:

- **Educational Institutions**: Schools, colleges, and universities
- **Academic Administrators**: Teachers, principals, and administrative staff
- **Students**: Individual learners accessing their academic records
- **Demo and Learning**: Educational purposes and system demonstrations

The system is suitable for small to medium-sized educational institutions and can be customized for specific requirements.

## 🔐 License

**License for RiverTheme**

[RiverTheme.com](https://RiverTheme.com) makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a Pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).
