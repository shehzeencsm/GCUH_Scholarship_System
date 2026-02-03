<?php
include 'includes/security.php';
include 'includes/db_connect.php'; 
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_scholarship') {
    $name = isset($_POST['sch_name']) ? trim($_POST['sch_name']) : '';
    $type = isset($_POST['sch_type']) ? trim($_POST['sch_type']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $criteria = isset($_POST['criteria']) ? trim($_POST['criteria']) : '';
    $percent = isset($_POST['percent_funded']) ? floatval($_POST['percent_funded']) : 0;

    if (empty($name) || empty($type) || empty($criteria)) {
        $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>Please fill in all required fields.</div>";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO scholarships (sch_name, sch_type, description, criteria, percent_funded) VALUES (?, ?, ?, ?, ?)");
            
            if (!$stmt) {
                 throw new Exception("Add Scholarship prepare failed: " . $conn->error);
            }

            $stmt->bind_param("ssssd", $name, $type, $description, $criteria, $percent);
            $stmt->execute();
            $stmt->close();
            
            $message = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded'>Scholarship <strong>" . htmlspecialchars($name) . "</strong> added successfully!</div>";

        } catch (Exception $e) {
            $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>Error adding scholarship: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'delete_sch' && isset($_GET['id'])) {
    $sch_id = $_GET['id'];
    
    $conn->begin_transaction();

    try {
        $stmt_app = $conn->prepare("DELETE FROM applications WHERE sch_id = ?");
        
        if (!$stmt_app) {
             throw new Exception("Application delete prepare failed: " . $conn->error);
        }

        $stmt_app->bind_param("i", $sch_id);
        $stmt_app->execute();
        $stmt_app->close();
        
        $stmt = $conn->prepare("DELETE FROM scholarships WHERE sch_id = ?");
        
         if (!$stmt) {
             throw new Exception("Scholarship delete prepare failed: " . $conn->error);
        }

        $stmt->bind_param("i", $sch_id);
        $stmt->execute();
        $stmt->close();
        
        $conn->commit();

        $message = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded'>Scholarship ID <strong>" . htmlspecialchars($sch_id) . "</strong> and related applications deleted successfully.</div>";
        
    } catch (Exception $e) {
        $conn->rollback(); 
        $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>Error deleting scholarship: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $app_id = $_POST['app_id'];
    $new_status = $_POST['status'];

    try {
        $stmt = $conn->prepare("UPDATE applications SET status = ? WHERE app_id = ?");
        
        if (!$stmt) {
             throw new Exception("Update Status prepare failed: " . $conn->error);
        }

        $stmt->bind_param("si", $new_status, $app_id);
        $stmt->execute();
        $stmt->close();
        
        $message = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded'>Application ID <strong>" . htmlspecialchars($app_id) . "</strong> status updated to <strong>" . htmlspecialchars($new_status) . "</strong>.</div>";
        
    } catch (Exception $e) {
        $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>Error updating application status: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}


$scholarships = [];
try {
    $result = $conn->query("SELECT * FROM scholarships ORDER BY sch_type, sch_name");
    
    if ($result) {
        $scholarships = $result->fetch_all(MYSQLI_ASSOC);
        $result->free(); 
    }
} catch (Exception $e) {
    if (empty($message)) {
        $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>Error loading scholarships: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

$applications = [];
try {
    $sql = "SELECT 
                a.app_id, a.status, a.date_submitted, a.supporting_docs, 
                s.name AS student_name, s.reg_number, s.contact_email,
                sch.sch_name, sch.sch_type
            FROM applications a
            JOIN students s ON a.student_id = s.student_id
            JOIN scholarships sch ON a.sch_id = sch.sch_id
            ORDER BY a.date_submitted DESC";
    $result = $conn->query($sql);
    
    if ($result) {
        $applications = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    }
} catch (Exception $e) {
    if (empty($message)) {
        $message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>Error loading applications: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Scholarships - GCUH Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include 'css/style.css.php'; ?>
</head>
<body class="bg-gray-100">
    <?php include 'includes/header.php';?>

    <div class="flex pt-16">
        
        <?php include 'includes/sidebar.php';?>
    
        <main class="flex-1 p-8 ml-64"> 
            <h2 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-2 border-gray-300">Scholarship Management</h2>
            
            <?php echo $message; // Display success/error messages ?>

            <div class="bg-white p-6 rounded-lg shadow-lg mb-8">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2"> Review Scholarship Applications</h3>
                <p class="text-sm text-gray-600 mb-4">Applications approved in "Manage Applications" will appear here. You can update their status or review details.</p>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applicant Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registration #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Scholarship</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Submitted</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (count($applications) > 0): ?>
                                <?php foreach ($applications as $app): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($app['student_name']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($app['reg_number']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($app['sch_name']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            <?php echo date('Y-m-d H:i', strtotime($app['date_submitted'])); ?>
                                            <?php if (!empty($app['supporting_docs'])): ?>
                                                <br><a href="<?php echo htmlspecialchars($app['supporting_docs']); ?>" target="_blank" class="text-blue-600 hover:underline text-xs">View Docs</a>
                                            <?php endif; ?>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <?php 
                                            $app_status_clean = strtolower(trim($app['status']));
                                            $status_class = '';
                                            if ($app_status_clean == 'approved') {
                                                $status_class = 'bg-green-100 text-green-800';
                                            } else if ($app_status_clean == 'rejected') {
                                                $status_class = 'bg-red-100 text-red-800';
                                            } else {
                                                $status_class = 'bg-yellow-100 text-yellow-800';
                                            }
                                            ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $status_class; ?>">
                                                <?php echo htmlspecialchars(ucfirst(trim($app['status']))); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <form action="manage_scholarships.php" method="POST" class="inline-flex space-x-2" onsubmit="return confirm('Are you sure you want to update the status of this application?');">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="app_id" value="<?php echo htmlspecialchars($app['app_id']); ?>">
                                                
                                                <?php 
                                                $current_status = strtolower(trim($app['status']));
                                                ?>
                                                <select name="status" class="border border-gray-300 rounded-md text-sm p-1 focus:outline-none focus:ring-2 focus:ring-red-500">
                                                    <option value="Pending" <?php echo ($current_status == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="Approved" <?php echo ($current_status == 'approved') ? 'selected' : ''; ?>>Approved</option>
                                                    <option value="Rejected" <?php echo ($current_status == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                                                </select>
                                                <button type="submit" class="bg-red-900 text-white py-1 px-3 rounded text-xs hover:bg-red-700 transition">
                                                    Update
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No scholarship applications found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <hr class="my-8">

            <h2 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-2 border-gray-300"> Manage Scholarship Types</h2>

            <div class="bg-white p-6 rounded-lg shadow-lg mb-8">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Add New Scholarship Program</h3>
                <form action="manage_scholarships.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <input type="hidden" name="action" value="add_scholarship">
                    
                    <div class="lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Scholarship Name (e.g., Need-cum-Merit 100%)</label>
                        <input type="text" name="sch_name" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Type</label>
                        <select name="sch_type" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                            <option value="Need">Need-Based</option>
                            <option value="Merit">Merit/Performance-Based</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Funding Percentage (e.g., 100 or 50)</label>
                        <input type="number" step="0.01" name="percent_funded" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="2" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" placeholder="Brief description of the scholarship..."></textarea>
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-sm font-medium text-gray-700">Criteria Summary</label>
                        <textarea name="criteria" rows="3" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" placeholder="Eligibility criteria and requirements..."></textarea>
                    </div>
                    <div class="lg:col-span-4 flex items-end">
                        <button type="submit" class="bg-accent hover:bg-yellow-500 text-primary font-bold py-2 px-4 rounded transition duration-150 w-full">
                            Add Scholarship Program
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Active Scholarship Programs</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Funded %</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Criteria</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (count($scholarships) > 0): ?>
                                <?php foreach ($scholarships as $sch): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($sch['sch_id']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($sch['sch_name']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($sch['sch_type']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($sch['percent_funded']); ?>%</td>
                                        <td class="px-6 py-4 max-w-xs text-sm text-gray-700 overflow-hidden truncate"><?php echo htmlspecialchars($sch['criteria']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <a href="#" class="text-blue-600 hover:text-blue-900 underline">Edit</a>
                                            <span class="text-gray-400">|</span>
                                            <a href="manage_scholarships.php?action=delete_sch&id=<?php echo htmlspecialchars($sch['sch_id']); ?>" 
                                                onclick="return confirm('WARNING: Deleting this scholarship will also delete all associated applications. Are you sure?');"
                                                class="text-red-600 hover:text-red-900 underline">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No scholarship programs defined yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>
</html>