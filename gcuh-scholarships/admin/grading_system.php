<?php
include 'includes/security.php';
include 'includes/db_connect.php';

$message = ''; 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_grade') {
    $reg_number = $_POST['reg_number'];
    $semester = $_POST['semester'];
    $course_code = $_POST['course_code'];
    $gpa_or_marks = $_POST['gpa_or_marks'];
    
    $merit_position = $_POST['merit_position'] ?? NULL;

    $conn->begin_transaction(); 

    try {
        $stmt_student = $conn->prepare("SELECT student_id FROM students WHERE reg_number = ?");
        
        if (!$stmt_student) {
            throw new Exception("Student ID prepare failed: " . $conn->error);
        }
        
        $stmt_student->bind_param("s", $reg_number);
        $stmt_student->execute();
        $result_student = $stmt_student->get_result();
        $student = $result_student->fetch_assoc();
        $stmt_student->close();

        if ($student) {
            $student_id = $student['student_id'];
            
            $stmt_grade = $conn->prepare("INSERT INTO grades (student_id, semester, course_code, gpa_or_marks, merit_position) VALUES (?, ?, ?, ?, ?)");
            
            if (!$stmt_grade) {
                 throw new Exception("Grade insert prepare failed: " . $conn->error);
            }

            $stmt_grade->bind_param("issss", $student_id, $semester, $course_code, $gpa_or_marks, $merit_position);
            $stmt_grade->execute();
            $stmt_grade->close();
            
            $conn->commit(); 
            
            $message = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded'>Grade for Reg. No. <b>" . htmlspecialchars($reg_number) . "</b> added successfully!</div>";

        } else {
            $conn->rollback(); 
            $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>Error: Student with Registration Number </b>" . htmlspecialchars($reg_number) . "<b> not found.</div>";
        }

    } catch (Exception $e) {
        $conn->rollback(); 
        $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>Error processing grade: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'delete_grade' && isset($_GET['id'])) {
    $grade_id = $_GET['id'];
    try {
        $stmt = $conn->prepare("DELETE FROM grades WHERE grade_id = ?");
        
        if (!$stmt) {
             throw new Exception("Delete prepare failed: " . $conn->error);
        }

        $stmt->bind_param("i", $grade_id); // 'i' for integer grade_id
        $stmt->execute();
        $stmt->close();
        
        if ($conn->affected_rows > 0) {
             $message = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded'>Grade Record ID **" . htmlspecialchars($grade_id) . "** deleted successfully.</div>";
        } else {
             $message = "<div class='bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded'>Warning: Grade Record ID **" . htmlspecialchars($grade_id) . "** not found or already deleted.</div>";
        }

    } catch (Exception $e) {
        $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>Error deleting grade: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

$grades = [];
try {
    $sql = "SELECT 
                g.grade_id, g.semester, g.course_code, g.gpa_or_marks, g.merit_position,
                s.name AS student_name, s.reg_number 
            FROM grades g
            JOIN students s ON g.student_id = s.student_id
            ORDER BY s.name, g.semester DESC, g.course_code";
    
    $result = $conn->query($sql);
    
    if ($result) {
        $grades = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    } else {
        throw new Exception("Grade fetch query failed: " . $conn->error);
    }
    
} catch (Exception $e) {
    $message .= "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>Error fetching grades: " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grading System - GCUH Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include 'css/style.css.php'; ?>
</head>
<body class="bg-gray-100">
    <?php include 'includes/header.php';?>

    <div class="flex pt-16">
        
        <?php include 'includes/sidebar.php';?>

        <main class="flex-1 p-8 ml-64"> 
            <h2 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-2 border-gray-300">📈 Grading System Management</h2>
            
            <?php echo $message; ?>

            <div class="bg-white p-6 rounded-lg shadow-lg mb-8">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">➕ Add / Update Student Grade Record</h3>
                <form action="grading_system.php" method="POST" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    <input type="hidden" name="action" value="add_grade">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Reg. Number</label>
                        <input type="text" name="reg_number" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" placeholder="e.g., 2022-CS-123">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Semester</label>
                        <input type="text" name="semester" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" placeholder="e.g., Fall 2024">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Course Code</label>
                        <input type="text" name="course_code" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" placeholder="e.g., CS-401">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">GPA / Marks (e.g., 3.5)</label>
                        <input type="number" step="0.01" name="gpa_or_marks" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Merit Position (Optional)</label>
                        <input type="number" name="merit_position" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" placeholder="e.g., 1 (for position holders)">
                    </div>
                    
                    <div class="lg:col-span-5 flex justify-end">
                        <button type="submit" class="bg-accent hover:bg-yellow-500 text-primary font-bold py-2 px-4 rounded transition duration-150">
                            Save Grade Record
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">All Student Grade Records</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reg. Number</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">GPA/Marks</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Merit Position</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (count($grades) > 0): ?>
                                <?php foreach ($grades as $grade): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($grade['student_name']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($grade['reg_number']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($grade['semester']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($grade['course_code']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-bold"><?php echo htmlspecialchars($grade['gpa_or_marks']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            <?php echo $grade['merit_position'] ? htmlspecialchars($grade['merit_position']) : '-'; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="grading_system.php?action=delete_grade&id=<?php echo $grade['grade_id']; ?>" 
                                                onclick="return confirm('Are you sure you want to delete this grade record?');"
                                                class="text-red-600 hover:text-red-900">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">No grade records found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</body>
</html>