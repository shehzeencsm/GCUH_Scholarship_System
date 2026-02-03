<?php
include 'includes/security.php';
include 'includes/db_connect.php';

$message = ''; 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $name = $_POST['name'];
    $reg_number = $_POST['reg_number'];
    $email = $_POST['contact_email'];
    $department = $_POST['department'];
    $initial_password = $_POST['password']; 
    $password_hash = password_hash($initial_password, PASSWORD_DEFAULT); 

    try {

        $stmt = $conn->prepare("INSERT INTO students (name, reg_number, password_hash, contact_email, department) VALUES (?, ?, ?, ?, ?)");
        
        if (!$stmt) {
             throw new Exception("Add Student prepare failed: " . $conn->error);
        }

        $stmt->bind_param("sssss", $name, $reg_number, $password_hash, $email, $department);
        $stmt->execute();
        $stmt->close();
        
        $message = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded'>Student **" . htmlspecialchars($name) . "** added successfully!</div>";

    } catch (Exception $e) {
        $error_message = $e->getMessage();
        if ($conn->errno == 1062) {
             $error_message = "A student with that registration number or email already exists.";
        }
        $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>Error adding student: " . htmlspecialchars($error_message) . "</div>";
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
        
         if (!$stmt) {
             throw new Exception("Delete Student prepare failed: " . $conn->error);
        }

        $stmt->bind_param("i", $id); 
        $stmt->execute();
        $stmt->close();
        
        if ($conn->affected_rows > 0) {
             $message = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded'>Student ID **" . htmlspecialchars($id) . "** deleted successfully!</div>";
        } else {
             $message = "<div class='bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded'>Warning: Student ID **" . htmlspecialchars($id) . "** not found or already deleted.</div>";
        }

    } catch (Exception $e) {
        $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>Error deleting student: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

$students = [];
try {
    $result = $conn->query("SELECT * FROM students ORDER BY student_id DESC");
    
    if ($result) {
        $students = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    }
    
} catch (Exception $e) {
    $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>Error fetching students: " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - GCUH Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include 'css/style.css.php'; ?>
</head>
<body class="bg-gray-100">
    <?php include 'includes/header.php';?>

    <div class="flex pt-16">
        
        <?php include 'includes/sidebar.php';?>

        <main class="flex-1 p-8 ml-64"> 
            <h2 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-2 border-gray-300">Manage Students </h2>
            
            <?php echo $message;  ?>

            <div class="bg-white p-6 rounded-lg shadow-lg mb-8">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">➕ Add New Student</h3>
                <form action="manage_users.php" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="hidden" name="action" value="add">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Full Name</label>
                        <input type="text" name="name" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Reg. Number</label>
                        <input type="text" name="reg_number" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email (Login)</label>
                        <input type="email" name="contact_email" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Department</label>
                        <input type="text" name="department" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Initial Password</label>
                        <input type="password" name="password" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    
                    <div class="flex items-end">
                        <button type="submit" class="bg-accent hover:bg-yellow-500 text-primary font-bold py-2 px-4 rounded transition duration-150 w-full">
                            Add Student
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Current Registered Students</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reg. Number</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (count($students) > 0): ?>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($student['student_id']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($student['name']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($student['reg_number']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($student['contact_email']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($student['department']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <a href="#" class="text-primary hover:text-red-700">Edit</a>
                                            <a href="manage_users.php?action=delete&id=<?php echo $student['student_id']; ?>" 
                                                onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.');"
                                                class="text-red-600 hover:text-red-900">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No students registered yet.</td>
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