<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "gcu_scholarship_portal";
$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $rollnumber = isset($_POST['rollnumber']) ? trim($_POST['rollnumber']) : '';
    $password_input = isset($_POST['password']) ? $_POST['password'] : '';
    
    // Validate inputs
    if (empty($fullname) || empty($rollnumber) || empty($password_input)) {
        $error_message = "Please fill in all fields.";
    } else {
        // Clean roll number (remove extra spaces)
        $rollnumber = trim($rollnumber);
        
        // First, try to authenticate from students table (preferred method)
        // Check by registration number first (most reliable)
        $stmt = mysqli_prepare($conn, "SELECT student_id, name, reg_number, password_hash FROM students WHERE reg_number = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $rollnumber);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $student = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);
            
            if ($student) {
                // Verify password hash
                if (password_verify($password_input, $student['password_hash'])) {
                    // Also verify name matches (case-insensitive, but allow partial match or skip if empty)
                    $student_name_clean = strtolower(trim($student['name']));
                    $input_name_clean = strtolower(trim($fullname));
                    
                    if (empty($input_name_clean) || strpos($student_name_clean, $input_name_clean) !== false || strpos($input_name_clean, $student_name_clean) !== false) {
                        // Login successful - set session
                        $_SESSION['student_id'] = $student['student_id'];
                        $_SESSION['student_name'] = $student['name'];
                        $_SESSION['student_reg'] = $student['reg_number'];
                        
                        header("Location: dashboardstudent.php");
                        exit();
                    } else {
                        $error_message = "Name does not match the registration number. Please check your credentials.";
                    }
                } else {
                    // Password incorrect
                    $error_message = "Invalid password. Please check your credentials.";
                }
            } else {
                // Student not found in students table, check login_signupdb
                $stmt2 = mysqli_prepare($conn, "SELECT Name, `Roll number`, Password, Email FROM login_signupdb WHERE `Roll number` = ? AND Name = ?");
                if ($stmt2) {
                    mysqli_stmt_bind_param($stmt2, "ss", $rollnumber, $fullname);
                    mysqli_stmt_execute($stmt2);
                    $result2 = mysqli_stmt_get_result($stmt2);
                    $signup_student = mysqli_fetch_assoc($result2);
                    mysqli_stmt_close($stmt2);
                    
                    if ($signup_student) {
                        // Check plain password
                        if (trim($signup_student['Password']) === trim($password_input)) {
                            // Password matches in login_signupdb
                            // Try to find or create student in students table
                            $check_stmt = mysqli_prepare($conn, "SELECT student_id FROM students WHERE reg_number = ?");
                            if ($check_stmt) {
                                mysqli_stmt_bind_param($check_stmt, "s", $rollnumber);
                                mysqli_stmt_execute($check_stmt);
                                $check_result = mysqli_stmt_get_result($check_stmt);
                                $existing_student = mysqli_fetch_assoc($check_result);
                                mysqli_stmt_close($check_stmt);
                                
                                if ($existing_student) {
                                    // Student exists, use that ID
                                    $_SESSION['student_id'] = $existing_student['student_id'];
                                    $_SESSION['student_name'] = $signup_student['Name'];
                                    $_SESSION['student_reg'] = trim($signup_student['Roll number']);
                                    
                                    header("Location: dashboardstudent.php");
                                    exit();
                                } else {
                                    // Create student record from signup data
                                    $password_hash = password_hash($password_input, PASSWORD_DEFAULT);
                                    $email = trim($signup_student['Email']);
                                    $name = trim($signup_student['Name']);
                                    $reg_number = trim($signup_student['Roll number']);
                                    
                                    $insert_stmt = mysqli_prepare($conn, "INSERT INTO students (name, reg_number, password_hash, contact_email, department) VALUES (?, ?, ?, ?, ?)");
                                    if ($insert_stmt) {
                                        $department = 'General';
                                        mysqli_stmt_bind_param($insert_stmt, "sssss", $name, $reg_number, $password_hash, $email, $department);
                                        mysqli_stmt_execute($insert_stmt);
                                        $new_student_id = mysqli_insert_id($conn);
                                        mysqli_stmt_close($insert_stmt);
                                        
                                        if ($new_student_id) {
                                            $_SESSION['student_id'] = $new_student_id;
                                            $_SESSION['student_name'] = $name;
                                            $_SESSION['student_reg'] = $reg_number;
                                            
                                            header("Location: dashboardstudent.php");
                                            exit();
                                        }
                                    }
                                }
                            }
                            $error_message = "Account found but could not be linked to student system. Please contact administrator.";
                        } else {
                            $error_message = "Invalid password. Please check your credentials.";
                        }
                    } else {
                        $error_message = "Account not found. Please check your name and roll number, or sign up first.";
                    }
                }
            }
        } else {
            $error_message = "Database error. Please try again later.";
        }
    }
}

// Redirect back to login form with error message
header("Location: login form.php?error=" . urlencode($error_message));
exit();

