<?php
session_start();

$conn = mysqli_connect("localhost","root","","gcu_scholarship_portal");

if(!$conn){
    die("Database connection failed");
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $fullname   = trim($_POST['fullname']);
    $rollnumber = trim($_POST['rollnumber']);
    $cnic       = trim($_POST['cnic']);
    $email      = trim($_POST['email']);
    $password   = $_POST['password'];
    $cpassword  = $_POST['cpassword'];

    /* ================= Validation ================= */

    if(empty($fullname) || empty($rollnumber) || empty($cnic) || empty($email) || empty($password)){
        header("Location: sinup form.php?error=All fields are required");
        exit();
    }

    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        header("Location: sinup form.php?error=Invalid email format");
        exit();
    }

    if(strlen($email) > 100){
        header("Location: sinup form.php?error=Email too long (max 100 chars)");
        exit();
    }

    if(strlen($password) < 6){
        header("Location: sinup form.php?error=Password must be at least 6 characters");
        exit();
    }

    if($password !== $cpassword){
        header("Location: sinup form.php?error=Passwords do not match");
        exit();
    }

    /* ================= Check Duplicate ================= */

    // Roll check
    $check = mysqli_prepare($conn,
        "SELECT id FROM login_signupdb WHERE roll_number=?"
    );

    mysqli_stmt_bind_param($check,"s",$rollnumber);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if(mysqli_stmt_num_rows($check)>0){
        header("Location: sinup form.php?error=Roll number already exists");
        exit();
    }

    mysqli_stmt_close($check);


    // Email check (students)
    $check2 = mysqli_prepare($conn,
        "SELECT student_id FROM students WHERE contact_email=?"
    );

    mysqli_stmt_bind_param($check2,"s",$email);
    mysqli_stmt_execute($check2);
    mysqli_stmt_store_result($check2);

    if(mysqli_stmt_num_rows($check2)>0){
        header("Location: sinup form.php?error=Email already registered");
        exit();
    }

    mysqli_stmt_close($check2);


    /* ================= Insert User ================= */

    $hash = password_hash($password,PASSWORD_DEFAULT);


    // Insert into login_signupdb
    $stmt = mysqli_prepare($conn,
    "INSERT INTO login_signupdb
    (name,roll_number,cnic_number,email,password_hash)
    VALUES (?,?,?,?,?)"
    );

    mysqli_stmt_bind_param($stmt,"sssss",
        $fullname,
        $rollnumber,
        $cnic,
        $email,
        $hash
    );

    if(!mysqli_stmt_execute($stmt)){
        header("Location: sinup form.php?error=Signup failed");
        exit();
    }

    mysqli_stmt_close($stmt);


    // Insert into students
    $dept = "General";

    $stmt2 = mysqli_prepare($conn,
    "INSERT INTO students
    (name,reg_number,password_hash,contact_email,department)
    VALUES (?,?,?,?,?)"
    );

    mysqli_stmt_bind_param($stmt2,"sssss",
        $fullname,
        $rollnumber,
        $hash,
        $email,
        $dept
    );

    mysqli_stmt_execute($stmt2);

    $student_id = mysqli_insert_id($conn);

    mysqli_stmt_close($stmt2);


    /* ================= Auto Login ================= */

    $_SESSION['student_id']   = $student_id;
    $_SESSION['student_name'] = $fullname;
    $_SESSION['student_reg']  = $rollnumber;


    header("Location: dashboardstudent.php");
    exit();
}

header("Location: sinup form.php");
exit();
?>
