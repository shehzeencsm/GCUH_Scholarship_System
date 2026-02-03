<?php
session_start();

// Increase PHP upload limits programmatically (if .htaccess doesn't work)
ini_set('upload_max_filesize', '50M');
ini_set('post_max_size', '50M');
ini_set('max_execution_time', '300');
ini_set('max_input_time', '300');
ini_set('memory_limit', '128M');

// Error reporting - remove in production or set to 0
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername="localhost";
$username="root";
$password="";
$database="gcu_scholarship_portal";
$conn= mysqli_connect($servername,$username,$password,$database);
if(!$conn){
    die("Your connection is not built due to error--" . mysqli_connect_error());
}

$error_message = "";
$success_message = "";

// File upload directory
$upload_dir = "uploads/";
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Maximum file size in bytes (5MB per file)
$max_file_size = 5 * 1024 * 1024;

if($_SERVER['REQUEST_METHOD']=='POST'){
    // Check for file upload size error first
    if(isset($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > (40 * 1024 * 1024)){
        $error_message = "Total file size exceeds the limit. Please reduce file sizes. Maximum allowed: 40MB total.";
    } else {
        // Get POST data with proper validation
        $name = isset($_POST['name']) ? mysqli_real_escape_string($conn, trim($_POST['name'])) : '';
        $fname = isset($_POST['fathername']) ? mysqli_real_escape_string($conn, trim($_POST['fathername'])) : '';
        $CNIC = isset($_POST['cnic']) ? mysqli_real_escape_string($conn, trim($_POST['cnic'])) : '';
        $phone = isset($_POST['phone']) ? mysqli_real_escape_string($conn, trim($_POST['phone'])) : '';
        $age = isset($_POST['age']) ? mysqli_real_escape_string($conn, trim($_POST['age'])) : '';
        $domicile = isset($_POST['domicile']) ? mysqli_real_escape_string($conn, trim($_POST['domicile'])) : '';
        $Status = isset($_POST['status']) ? mysqli_real_escape_string($conn, trim($_POST['status'])) : '';
        $Gender = isset($_POST['gender']) ? mysqli_real_escape_string($conn, trim($_POST['gender'])) : '';
        $Address = isset($_POST['address']) ? mysqli_real_escape_string($conn, trim($_POST['address'])) : '';
        $Degree1 = isset($_POST['degree1']) ? mysqli_real_escape_string($conn, trim($_POST['degree1'])) : '';
        $Board1 = isset($_POST['board1']) ? mysqli_real_escape_string($conn, trim($_POST['board1'])) : '';
        $Year1 = isset($_POST['year1']) ? mysqli_real_escape_string($conn, trim($_POST['year1'])) : '';
        $Marks1 = isset($_POST['marks1']) ? mysqli_real_escape_string($conn, trim($_POST['marks1'])) : '';
        $Toatal1 = isset($_POST['total1']) ? mysqli_real_escape_string($conn, trim($_POST['total1'])) : '';
        $Grade1 = isset($_POST['grade1']) ? mysqli_real_escape_string($conn, trim($_POST['grade1'])) : '';
        $Degree2 = isset($_POST['degree2']) ? mysqli_real_escape_string($conn, trim($_POST['degree2'])) : '';
        $Board2 = isset($_POST['board2']) ? mysqli_real_escape_string($conn, trim($_POST['board2'])) : '';
        $Year2 = isset($_POST['year2']) ? mysqli_real_escape_string($conn, trim($_POST['year2'])) : '';
        $Marks2 = isset($_POST['marks2']) ? mysqli_real_escape_string($conn, trim($_POST['marks2'])) : '';
        $Toatal2 = isset($_POST['total2']) ? mysqli_real_escape_string($conn, trim($_POST['total2'])) : '';
        $Grade2 = isset($_POST['grade2']) ? mysqli_real_escape_string($conn, trim($_POST['grade2'])) : '';

        // Handle file uploads
        $CNIC_file = '';
        $Domicile_file = '';
        $Matric_file = '';
        $Inter_file = '';
        $Photo = '';
        $Father_cnic = '';

        // Function to handle file upload
        function uploadFile($file_key, $upload_dir, $max_size, $conn) {
            if(isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] == UPLOAD_ERR_OK) {
                $file = $_FILES[$file_key];
                // Check file size
                if($file['size'] > $max_size) {
                    return array('error' => "File size exceeds 5MB limit for " . $file_key);
                }
                // Generate unique filename
                $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $unique_filename = uniqid() . '_' . time() . '.' . $file_extension;
                $target_path = $upload_dir . $unique_filename;
                
                // Move uploaded file
                if(move_uploaded_file($file['tmp_name'], $target_path)) {
                    return array('success' => $target_path);
                } else {
                    return array('error' => "Failed to upload " . $file_key);
                }
            }
            return array('success' => '');
        }

        // Upload files
        $file_results = array();
        $file_results['cnic'] = uploadFile('cnic_file', $upload_dir, $max_file_size, $conn);
        $file_results['domicile'] = uploadFile('domicile_file', $upload_dir, $max_file_size, $conn);
        $file_results['matric'] = uploadFile('matric_file', $upload_dir, $max_file_size, $conn);
        $file_results['inter'] = uploadFile('inter_file', $upload_dir, $max_file_size, $conn);
        $file_results['photo'] = uploadFile('photo', $upload_dir, $max_file_size, $conn);
        $file_results['father_cnic'] = uploadFile('father_cnic', $upload_dir, $max_file_size, $conn);

        // Check for upload errors
        $has_errors = false;
        foreach($file_results as $key => $result) {
            if(isset($result['error'])) {
                $error_message .= $result['error'] . "<br>";
                $has_errors = true;
            }
        }

        // Set file names if upload was successful
        if(!$has_errors) {
            $CNIC_file = isset($file_results['cnic']['success']) ? $file_results['cnic']['success'] : '';
            $Domicile_file = isset($file_results['domicile']['success']) ? $file_results['domicile']['success'] : '';
            $Matric_file = isset($file_results['matric']['success']) ? $file_results['matric']['success'] : '';
            $Inter_file = isset($file_results['inter']['success']) ? $file_results['inter']['success'] : '';
            $Photo = isset($file_results['photo']['success']) ? $file_results['photo']['success'] : '';
            $Father_cnic = isset($file_results['father_cnic']['success']) ? $file_results['father_cnic']['success'] : '';

            // Escape file names for SQL
            $CNIC_file = mysqli_real_escape_string($conn, $CNIC_file);
            $Domicile_file = mysqli_real_escape_string($conn, $Domicile_file);
            $Matric_file = mysqli_real_escape_string($conn, $Matric_file);
            $Inter_file = mysqli_real_escape_string($conn, $Inter_file);
            $Photo = mysqli_real_escape_string($conn, $Photo);
            $Father_cnic = mysqli_real_escape_string($conn, $Father_cnic);

            // Insert into application table (raw application form)
            $sql = "INSERT INTO `application`(`name`, `father_name`, `cnic_number`, `phone_no`, `age`, `domicle`, `marital_status`, `gender`, `address`, `degree`, `board`, `year`, `marks_obtained`, `total_marks`, `grade`, `inter_degree`, `inter_board`, `inter_year`, `inter_marks_obtained`, `inter_total_marks`, `inter_grade`, `cnic/b-form`, `domicile file`, `matric_certificate`, `intermediate_certificate`, `image`, `father/cnic`, `status`) 
                    VALUES ('$name', '$fname', '$CNIC', '$phone', '$age', '$domicile', '$Status', '$Gender', '$Address', '$Degree1', '$Board1', '$Year1', '$Marks1', '$Toatal1', '$Grade1', '$Degree2', '$Board2', '$Year2', '$Marks2', '$Toatal2', '$Grade2', '$CNIC_file', '$Domicile_file', '$Matric_file', '$Inter_file', '$Photo', '$Father_cnic', 'Pending')";
            
            $res = mysqli_query($conn, $sql);
            if($res){
                $application_sno = mysqli_insert_id($conn);
                $success_message = "Application submitted successfully!";
                
                // If student is logged in, also create a record in applications table
                if (isset($_SESSION['student_id']) && !empty($_SESSION['student_id'])) {
                    $student_id = intval($_SESSION['student_id']);
                    
                    // Get default scholarship ID (sch_id = 1)
                    $sch_id = 1;
                    
                    // Check if application already exists
                    $check_app = mysqli_prepare($conn, "SELECT app_id FROM applications WHERE student_id = ? AND sch_id = ?");
                    if ($check_app) {
                        mysqli_stmt_bind_param($check_app, "ii", $student_id, $sch_id);
                        mysqli_stmt_execute($check_app);
                        $check_result = mysqli_stmt_get_result($check_app);
                        $existing_app = mysqli_fetch_assoc($check_result);
                        mysqli_stmt_close($check_app);
                        
                        if (!$existing_app) {
                            // Create application record in applications table
                            $supporting_docs = $CNIC_file;
                            $status_app = 'Pending';
                            
                            $insert_app = mysqli_prepare($conn, "INSERT INTO applications (student_id, sch_id, status, supporting_docs, date_submitted) VALUES (?, ?, ?, ?, NOW())");
                            if ($insert_app) {
                                mysqli_stmt_bind_param($insert_app, "iiss", $student_id, $sch_id, $status_app, $supporting_docs);
                                mysqli_stmt_execute($insert_app);
                                mysqli_stmt_close($insert_app);
                            }
                        }
                    }
                }
            } else {
                $error_message = "Database error: " . mysqli_error($conn);
            }
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Scholarship Registration Form</title>
</head>

<body class="bg-gray-100">

<!-- HEADER -->
<header class="bg-white shadow-md border-b border-primary fixed w-full z-10">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex-shrink-0 flex items-center">
                <img src="images/logo.png" alt="GCUH Logo" class="h-10 w-10 mr-3">
                <span class="text-xl font-bold text-gray-800">GCUH Student Dashboard</span>
            </div>
            <div class="flex items-center">
                <span class="text-gray-600 mr-4">Welcome To Student Portal</span>
                <a href="admin_logout.php" class="bg-primary bg-red-900 text-white py-1 px-3 rounded-md text-sm font-medium hover:bg-red-700 transition">
                    Logout
                </a>
            </div>
        </div>
    </div>
</header>

<!-- MAIN FORM SECTION -->
<div class="pt-24 pb-10"> <!-- top padding because header is fixed -->
    <div class="max-w-4xl mx-auto bg-white p-8 rounded shadow-lg">
        <h1 class="text-3xl text-center text-red-900 font-bold mb-6">
            Scholarship Registration Form
        </h1>

        <?php if(!empty($error_message)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <strong>Error:</strong> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($success_message)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <strong>Success:</strong> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <form action="registration form.php" method="post" enctype="multipart/form-data">

            <!-- PERSONAL INFO -->
            <h2 class="text-xl font-semibold text-gray-800 mb-3">Personal Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" name="name" placeholder="Full Name" class="border p-2 rounded w-full" required>
                <input type="text" name="fathername" placeholder="Father's Name" class="border p-2 rounded w-full" required>
                <input type="text" name="cnic" placeholder="CNIC Number" class="border p-2 rounded w-full" required>
                <input type="text" name="phone" placeholder="Phone Number" class="border p-2 rounded w-full" required>
                <input type="text" name="age" placeholder="Age" class="border p-2 rounded w-full" required>
                <input type="text" name="domicile" placeholder="Domicile" class="border p-2 rounded w-full" required>

                <select name="status" class="border p-2 rounded w-full" required>
                    <option value="" disabled selected>Marital Status</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Divorced">Divorced</option>
                </select>

                <select name="gender" class="border p-2 rounded w-full" required>
                    <option value="" disabled selected>Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>

                <input type="text" name="address" placeholder="Address" class="border p-2 rounded w-full col-span-2" required>
            </div>

            <hr class="my-6">

            <!-- EDUCATION TABLE -->
            <h2 class="text-xl font-semibold text-gray-800 mb-3">Educational Information</h2>

            <table class="w-full border mb-4">
                <thead>
                    <tr class="bg-gray-200">
                        <th  class="border p-2">Degree</th>
                        <th class="border p-2">Board</th>
                        <th class="border p-2">Year</th>
                        <th class="border p-2">Marks Obtained</th>
                        <th class="border p-2">Total Marks</th>
                        <th class="border p-2">Grade</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="border p-2"><input type="text" name="degree1" value="Matric" class="w-full p-1 border rounded"></td>
                        <td class="border p-2"><input type="text" name="board1" class="w-full p-1 border rounded" required></td>
                        <td class="border p-2"><input type="text" name="year1" class="w-full p-1 border rounded" required></td>
                        <td class="border p-2"><input type="text" name="marks1" class="w-full p-1 border rounded" required></td>
                        <td class="border p-2"><input type="text" name="total1" class="w-full p-1 border rounded" required></td>
                        <td class="border p-2"><input type="text" name="grade1" class="w-full p-1 border rounded" required></td>
                    </tr>

                    <tr>
                        <td class="border p-2"><input type="text" name="degree2" value="Intermediate" class="w-full p-1 border rounded"></td>
                        <td class="border p-2"><input type="text" name="board2" class="w-full p-1 border rounded" required></td>
                        <td class="border p-2"><input type="text" name="year2" class="w-full p-1 border rounded" required></td>
                        <td class="border p-2"><input type="text" name="marks2" class="w-full p-1 border rounded" required></td>
                        <td class="border p-2"><input type="text" name="total2" class="w-full p-1 border rounded" required></td>
                        <td class="border p-2"><input type="text" name="grade2" class="w-full p-1 border rounded" required></td>
                    </tr>
                </tbody>
            </table>

            <hr class="my-6">

            <!-- DOCUMENT UPLOAD SECTION -->
            <h2 class="text-xl font-semibold text-gray-800 mb-3">Required Documents</h2>
            <p class="text-sm text-gray-600 mb-4">Maximum file size: 5MB per file. Acceptable formats: PDF, JPG, PNG</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="font-semibold">CNIC / B-form</label>
                    <input type="file" name="cnic_file" accept=".pdf,.jpg,.jpeg,.png" class="w-full border p-2 rounded" required>
                    <p class="text-xs text-gray-500">Max 5MB</p>
                </div>
                <div>
                    <label class="font-semibold">Domicile</label>
                    <input type="file" name="domicile_file" accept=".pdf,.jpg,.jpeg,.png" class="w-full border p-2 rounded" required>
                    <p class="text-xs text-gray-500">Max 5MB</p>
                </div>
                <div>
                    <label class="font-semibold">Matric Certificate</label>
                    <input type="file" name="matric_file" accept=".pdf,.jpg,.jpeg,.png" class="w-full border p-2 rounded" required>
                    <p class="text-xs text-gray-500">Max 5MB</p>
                </div>
                <div>
                    <label class="font-semibold">Intermediate Certificate</label>
                    <input type="file" name="inter_file" accept=".pdf,.jpg,.jpeg,.png" class="w-full border p-2 rounded" required>
                    <p class="text-xs text-gray-500">Max 5MB</p>
                </div>
                <div>
                    <label class="font-semibold">Recent Photograph</label>
                    <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="w-full border p-2 rounded" required>
                    <p class="text-xs text-gray-500">Max 5MB</p>
                </div>
                <div>
                    <label class="font-semibold">Father CNIC</label>
                    <input type="file" name="father_cnic" accept=".pdf,.jpg,.jpeg,.png" class="w-full border p-2 rounded" required>
                    <p class="text-xs text-gray-500">Max 5MB</p>
                </div>
            </div>

            <button type="submit" class="w-full bg-red-900 text-white p-3 mt-6 rounded hover:bg-red-800">
                Submit Application
            </button>

        </form>
    </div>
</div>

<!-- FOOTER -->
<footer class="bg-gray-100 text-red-950 py-6 mt-10 font-bold border-t-4 border-orange-500">
    <div class="container mx-auto flex flex-col lg:flex-row justify-between items-center px-4">
        <p>GC University Hyderabad, Kali Mori Hyderabad Sindh, Pakistan</p>
        <p>© 2025 All rights reserved - GCUH</p>
    </div>
</footer>

<!-- SCRIPT -->
<script>
    // File size validation on client side
    document.querySelector('form').addEventListener('submit', function(e) {
        const fileInputs = document.querySelectorAll('input[type="file"]');
        let totalSize = 0;
        const maxTotalSize = 40 * 1024 * 1024; // 40MB in bytes
        
        fileInputs.forEach(function(input) {
            if(input.files.length > 0) {
                const fileSize = input.files[0].size;
                const maxFileSize = 5 * 1024 * 1024; // 5MB per file
                
                if(fileSize > maxFileSize) {
                    e.preventDefault();
                    alert('File "' + input.previousElementSibling.textContent + '" exceeds 5MB limit. Please compress or reduce the file size.');
                    return false;
                }
                
                totalSize += fileSize;
            }
        });
        
        if(totalSize > maxTotalSize) {
            e.preventDefault();
            alert('Total file size exceeds 40MB limit. Please reduce file sizes.');
            return false;
        }
    });
</script>

</body>
</html>
