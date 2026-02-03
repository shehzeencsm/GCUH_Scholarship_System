<?php
include 'includes/security.php';
include 'includes/db_connect.php';

$message = '';

// Handle approve/reject actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $sno = intval($_GET['id']);
    $action = $_GET['action'];
    
    try {
        // Get application details
        $stmt = $conn->prepare("SELECT * FROM `application` WHERE sno = ?");
        $stmt->bind_param("i", $sno);
        $stmt->execute();
        $result = $stmt->get_result();
        $app_data = $result->fetch_assoc();
        $stmt->close();
        
        if ($app_data) {
            if ($action == 'approve') {
                // Update status in application table
                $status = 'Approved';
                $update_stmt = $conn->prepare("UPDATE `application` SET status = ? WHERE sno = ?");
                $update_stmt->bind_param("si", $status, $sno);
                $update_stmt->execute();
                $update_stmt->close();
                
                // Create or get student record
                // First, try to find student by name (case-insensitive)
                $student_id = null;
                $check_name_stmt = $conn->prepare("SELECT student_id, reg_number, contact_email FROM students WHERE LOWER(TRIM(name)) = LOWER(TRIM(?))");
                if ($check_name_stmt) {
                    $app_name = trim($app_data['name']);
                    $check_name_stmt->bind_param("s", $app_name);
                    $check_name_stmt->execute();
                    $name_result = $check_name_stmt->get_result();
                    $student_row = $name_result->fetch_assoc();
                    $check_name_stmt->close();
                    
                    if ($student_row) {
                        $student_id = $student_row['student_id'];
                    }
                }
                
                // Also check if there's an application in applications table that might match by checking existing student applications
                // This helps link to students who already have pending applications
                if (!$student_id && isset($app_data['cnic_number'])) {
                    // Try to find by checking if there's already an application from this name
                    // and get the student_id from that application
                    $check_app_stmt = $conn->prepare("SELECT DISTINCT a.student_id FROM applications a 
                                                      JOIN students s ON a.student_id = s.student_id 
                                                      WHERE LOWER(TRIM(s.name)) = LOWER(TRIM(?)) 
                                                      LIMIT 1");
                    if ($check_app_stmt) {
                        $app_name = trim($app_data['name']);
                        $check_app_stmt->bind_param("s", $app_name);
                        $check_app_stmt->execute();
                        $app_student_result = $check_app_stmt->get_result();
                        $app_student_row = $app_student_result->fetch_assoc();
                        $check_app_stmt->close();
                        
                        if ($app_student_row) {
                            $student_id = $app_student_row['student_id'];
                        }
                    }
                }
                
                // If not found, create new student record
                if (!$student_id) {
                    // Generate email and reg number
                    $app_name_clean = preg_replace('/[^a-zA-Z0-9]/', '', trim($app_data['name']));
                    $email = strtolower($app_name_clean) . '@student.gcuh.edu.pk';
                    $reg_number = 'REG-' . date('Y') . '-' . str_pad($sno, 4, '0', STR_PAD_LEFT);
                    
                    // Check if email or reg_number already exists
                    $check_dup_stmt = $conn->prepare("SELECT student_id FROM students WHERE contact_email = ? OR reg_number = ?");
                    if ($check_dup_stmt) {
                        $check_dup_stmt->bind_param("ss", $email, $reg_number);
                        $check_dup_stmt->execute();
                        $dup_result = $check_dup_stmt->get_result();
                        $dup_row = $dup_result->fetch_assoc();
                        $check_dup_stmt->close();
                        
                        if ($dup_row) {
                            $student_id = $dup_row['student_id'];
                        }
                    }
                    
                    if (!$student_id) {
                        // Create new student record
                        $password_hash = password_hash($reg_number, PASSWORD_DEFAULT);
                        $insert_stmt = $conn->prepare("INSERT INTO students (name, reg_number, password_hash, contact_email, department) VALUES (?, ?, ?, ?, ?)");
                        $department = 'General'; // Default or extract from application
                        $insert_stmt->bind_param("sssss", $app_data['name'], $reg_number, $password_hash, $email, $department);
                        $insert_stmt->execute();
                        $student_id = $conn->insert_id;
                        $insert_stmt->close();
                    }
                }
                
                // Get first available scholarship or use default (sch_id = 1)
                $sch_id = 1; // Default scholarship - you can modify this logic
                
                // Check if application already exists in applications table for this student and scholarship
                $check_app_stmt = $conn->prepare("SELECT app_id, status FROM applications WHERE student_id = ? AND sch_id = ?");
                $check_app_stmt->bind_param("ii", $student_id, $sch_id);
                $check_app_stmt->execute();
                $app_result = $check_app_stmt->get_result();
                $app_exists = $app_result->fetch_assoc();
                $check_app_stmt->close();
                
                $supporting_docs = isset($app_data['cnic/b-form']) ? $app_data['cnic/b-form'] : '';
                $status_app = 'Approved';
                
                if ($app_exists) {
                    // Update existing application record
                    $update_app_stmt = $conn->prepare("UPDATE applications SET status = ?, supporting_docs = ? WHERE app_id = ?");
                    $update_app_stmt->bind_param("ssi", $status_app, $supporting_docs, $app_exists['app_id']);
                    $update_app_stmt->execute();
                    $update_app_stmt->close();
                    
                    $message = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4'>Application #{$sno} approved successfully! Status updated to 'Approved' for student (ID: {$student_id}). The application is now visible in Scholarship Management and student dashboard.</div>";
                } else {
                    // Create new application record in applications table
                    $insert_app_stmt = $conn->prepare("INSERT INTO applications (student_id, sch_id, status, supporting_docs, date_submitted) VALUES (?, ?, ?, ?, NOW())");
                    $insert_app_stmt->bind_param("iiss", $student_id, $sch_id, $status_app, $supporting_docs);
                    if ($insert_app_stmt->execute()) {
                        $new_app_id = $conn->insert_id;
                        $message = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4'>Application #{$sno} approved successfully! Student record (ID: {$student_id}) and application (ID: {$new_app_id}) created. The application is now visible in Scholarship Management and student dashboard.</div>";
                    } else {
                        $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Application approved in raw table, but error creating application record: " . htmlspecialchars($conn->error) . "</div>";
                    }
                    $insert_app_stmt->close();
                }
                
            } elseif ($action == 'reject') {
                // Update status in application table
                $status = 'Rejected';
                $update_stmt = $conn->prepare("UPDATE `application` SET status = ? WHERE sno = ?");
                $update_stmt->bind_param("si", $status, $sno);
                $update_stmt->execute();
                $update_stmt->close();
                
                // Also update status in applications table if student exists
                // Try to find student by name
                $app_name = trim($app_data['name']);
                $find_student_stmt = $conn->prepare("SELECT student_id FROM students WHERE LOWER(TRIM(name)) = LOWER(TRIM(?)) LIMIT 1");
                if ($find_student_stmt) {
                    $find_student_stmt->bind_param("s", $app_name);
                    $find_student_stmt->execute();
                    $student_result = $find_student_stmt->get_result();
                    $student_found = $student_result->fetch_assoc();
                    $find_student_stmt->close();
                    
                    if ($student_found) {
                        $student_id_reject = $student_found['student_id'];
                        $sch_id_reject = 1; // Default scholarship
                        
                        // Update or create rejected application record
                        $check_reject_app = $conn->prepare("SELECT app_id FROM applications WHERE student_id = ? AND sch_id = ?");
                        if ($check_reject_app) {
                            $check_reject_app->bind_param("ii", $student_id_reject, $sch_id_reject);
                            $check_reject_app->execute();
                            $reject_app_result = $check_reject_app->get_result();
                            $reject_app_exists = $reject_app_result->fetch_assoc();
                            $check_reject_app->close();
                            
                            if ($reject_app_exists) {
                                // Update existing application status
                                $update_reject_app = $conn->prepare("UPDATE applications SET status = 'Rejected' WHERE app_id = ?");
                                $update_reject_app->bind_param("i", $reject_app_exists['app_id']);
                                $update_reject_app->execute();
                                $update_reject_app->close();
                            } else {
                                // Create rejected application record
                                $supporting_docs_reject = isset($app_data['cnic/b-form']) ? $app_data['cnic/b-form'] : '';
                                $insert_reject_app = $conn->prepare("INSERT INTO applications (student_id, sch_id, status, supporting_docs, date_submitted) VALUES (?, ?, 'Rejected', ?, NOW())");
                                $insert_reject_app->bind_param("iis", $student_id_reject, $sch_id_reject, $supporting_docs_reject);
                                $insert_reject_app->execute();
                                $insert_reject_app->close();
                            }
                        }
                    }
                }
                
                $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Application #{$sno} rejected.</div>";
            }
        } else {
            $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Application not found.</div>";
        }
    } catch (Exception $e) {
        $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

// Ensure status column exists in application table
$check_column = $conn->query("SHOW COLUMNS FROM `application` LIKE 'status'");
if ($check_column->num_rows == 0) {
    try {
        $conn->query("ALTER TABLE `application` ADD COLUMN `status` VARCHAR(20) DEFAULT 'Pending'");
    } catch (Exception $e) {
        // Error adding column
    }
}

// Fetch applications
$result = $conn->query("SELECT * FROM `application` ORDER BY sno DESC");
$applications = [];
if ($result) {
    $applications = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Applications</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include 'css/style.css.php'; ?>
</head>

<body class="bg-gray-100">

<?php include 'includes/header.php'; ?>
<div class="flex pt-16">
<?php include 'includes/sidebar.php'; ?>

<main class="flex-1 p-8 ml-64">
    
<h2 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-2">
All Scholarship Applications
</h2>

<?php echo $message; ?>

<div class="bg-white p-6 rounded shadow overflow-x-auto">

<table class="min-w-max w-full border text-sm">
<thead class="bg-gray-200">
<tr>
    <th class="border p-2">ID</th>
    <th class="border p-2">Name</th>
    <th class="border p-2">Father Name</th>
    <th class="border p-2">CNIC</th>
    <th class="border p-2">Phone</th>
    <th class="border p-2">Age</th>
    <th class="border p-2">Domicile</th>
    <th class="border p-2">Marital Status</th>
    <th class="border p-2">Gender</th>
    <th class="border p-2">Address</th>

    <!-- Matric Row -->
    <th class="border p-2">Matric Degree</th>
    <th class="border p-2">Board</th>
    <th class="border p-2">Year</th>
    <th class="border p-2">Marks</th>
    <th class="border p-2">Total</th>
    <th class="border p-2">Grade</th>

    <!-- Inter Row -->
    <th class="border p-2">Inter Degree</th>
    <th class="border p-2">Board</th>
    <th class="border p-2">Year</th>
    <th class="border p-2">Marks</th>
    <th class="border p-2">Total</th>
    <th class="border p-2">Grade</th>

    <!-- Files -->
    <th class="border p-2">CNIC File</th>
    <th class="border p-2">Domicile File</th>
    <th class="border p-2">Matric File</th>
    <th class="border p-2">Inter File</th>
    <th class="border p-2">Photo</th>
    <th class="border p-2">Father CNIC</th>
    <th class="border p-2">Application Status</th>
    <th class="border p-2">Actions</th>
</tr>
</thead>

<tbody>

<?php foreach ($applications as $a): ?>
<tr>
    <td class="border p-2"><?= $a['sno'] ?></td>
    <td class="border p-2"><?= $a['name'] ?></td>
    <td class="border p-2"><?= $a['father_name'] ?></td>
    <td class="border p-2"><?= $a['cnic_number'] ?></td>
    <td class="border p-2"><?= $a['phone_no'] ?></td>
    <td class="border p-2"><?= $a['age'] ?></td>
    <td class="border p-2"><?= $a['domicle'] ?></td>
    <td class="border p-2"><?= $a['marital_status'] ?></td>
    <td class="border p-2"><?= $a['gender'] ?></td>
    <td class="border p-2"><?= $a['address'] ?></td>

    <!-- Matric -->
    <td class="border p-2"><?= $a['degree'] ?></td>
    <td class="border p-2"><?= $a['board'] ?></td>
    <td class="border p-2"><?= $a['year'] ?></td>
    <td class="border p-2"><?= $a['marks_obtained'] ?></td>
    <td class="border p-2"><?= $a['total_marks'] ?></td>
    <td class="border p-2"><?= $a['grade'] ?></td>

    <!-- Inter -->
    <td class="border p-2"><?= $a['inter_degree'] ?></td>
    <td class="border p-2"><?= $a['inter_board'] ?></td>
    <td class="border p-2"><?= $a['inter_year'] ?></td>
    <td class="border p-2"><?= $a['inter_marks_obtained'] ?></td>
    <td class="border p-2"><?= $a['inter_total_marks'] ?></td>
    <td class="border p-2"><?= $a['inter_grade'] ?></td>

    <!-- Files -->
    <td class="border p-2">
        <?php if (!empty($a['cnic/b-form']) && $a['cnic/b-form'] != ' ' && $a['cnic/b-form'] != 'Array'): ?>
            <a href="<?php echo htmlspecialchars($a['cnic/b-form']); ?>" target="_blank" class="text-blue-600 hover:underline text-xs">View</a>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
    <td class="border p-2">
        <?php if (!empty($a['domicile file']) && $a['domicile file'] != ' ' && $a['domicile file'] != 'Array'): ?>
            <a href="<?php echo htmlspecialchars($a['domicile file']); ?>" target="_blank" class="text-blue-600 hover:underline text-xs">View</a>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
    <td class="border p-2">
        <?php if (!empty($a['matric_certificate']) && $a['matric_certificate'] != ' ' && $a['matric_certificate'] != 'Array'): ?>
            <a href="<?php echo htmlspecialchars($a['matric_certificate']); ?>" target="_blank" class="text-blue-600 hover:underline text-xs">View</a>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
    <td class="border p-2">
        <?php if (!empty($a['intermediate_certificate']) && $a['intermediate_certificate'] != ' ' && $a['intermediate_certificate'] != 'Array'): ?>
            <a href="<?php echo htmlspecialchars($a['intermediate_certificate']); ?>" target="_blank" class="text-blue-600 hover:underline text-xs">View</a>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
    <td class="border p-2">
        <?php if (!empty($a['image']) && $a['image'] != ' ' && $a['image'] != 'Array'): ?>
            <a href="<?php echo htmlspecialchars($a['image']); ?>" target="_blank" class="text-blue-600 hover:underline text-xs">View</a>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
    <td class="border p-2">
        <?php if (!empty($a['father/cnic'])): ?>
            <a href="<?php echo htmlspecialchars($a['father/cnic']); ?>" target="_blank" class="text-blue-600 hover:underline">View</a>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
    <td class="border p-2">
        <?php 
        $current_status = isset($a['status']) ? $a['status'] : 'Pending';
        $status_class = '';
        if ($current_status == 'Approved') $status_class = 'bg-green-100 text-green-800';
        elseif ($current_status == 'Rejected') $status_class = 'bg-red-100 text-red-800';
        else $status_class = 'bg-yellow-100 text-yellow-800';
        ?>
        <span class="px-2 py-1 rounded text-xs font-semibold <?php echo $status_class; ?>">
            <?php echo htmlspecialchars($current_status); ?>
        </span>
    </td>
    <td class="border p-2">
        <?php if ($current_status != 'Approved'): ?>
            <a href="manage_applications.php?action=approve&id=<?php echo $a['sno']; ?>" 
               onclick="return confirm('Are you sure you want to APPROVE this application? This will create a student record and send it to Scholarship Management.');"
               class="px-3 py-1 text-white bg-green-600 rounded hover:bg-green-700 text-sm">Approve</a>
        <?php endif; ?>
        <?php if ($current_status != 'Rejected'): ?>
            <a href="manage_applications.php?action=reject&id=<?php echo $a['sno']; ?>" 
               onclick="return confirm('Are you sure you want to REJECT this application?');"
               class="px-3 py-1 text-white bg-red-600 rounded hover:bg-red-700 text-sm mt-1 inline-block">Reject</a>
        <?php endif; ?>
        <?php if ($current_status == 'Approved'): ?>
            <span class="text-xs text-gray-500">✓ Sent to Scholarships</span>
        <?php endif; ?>
    </td>

</tr>
<?php endforeach; ?>

</tbody>
</table>

</div>

</main>
</div>
</body>
</html>
