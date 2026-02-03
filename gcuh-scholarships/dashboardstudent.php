  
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

// Get student ID from session only - require login
if (!isset($_SESSION['student_id']) || empty($_SESSION['student_id'])) {
    // Redirect to login page if not logged in
    header("Location: login form.php");
    exit();
}

$student_id = intval($_SESSION['student_id']);

// Fetch logged-in student information
$student_info = null;
$student_query = mysqli_prepare($conn, "SELECT * FROM students WHERE student_id = ?");
if ($student_query) {
    mysqli_stmt_bind_param($student_query, "i", $student_id);
    mysqli_stmt_execute($student_query);
    $result = mysqli_stmt_get_result($student_query);
    $student_info = mysqli_fetch_assoc($result);
    mysqli_stmt_close($student_query);
}

// Redirect to login if student not found
if (!$student_info) {
    unset($_SESSION['student_id']);
    header("Location: login form.php");
    exit();
}

// Fetch student's scholarship applications
$applications = [];
$total_applications = 0;
$pending_applications = 0;
$approved_applications = 0;
$rejected_applications = 0;

$applications_query = "SELECT 
    a.app_id, a.status, a.date_submitted, a.supporting_docs,
    sch.sch_name, sch.sch_type, sch.percent_funded, sch.description
    FROM applications a
    JOIN scholarships sch ON a.sch_id = sch.sch_id
    WHERE a.student_id = ?
    ORDER BY a.date_submitted DESC";

$stmt = mysqli_prepare($conn, $applications_query);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $student_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $applications[] = $row;
        $total_applications++;
        
        $status_clean = strtolower(trim($row['status']));
        if ($status_clean == 'pending') {
            $pending_applications++;
        } elseif ($status_clean == 'approved') {
            $approved_applications++;
        } elseif ($status_clean == 'rejected') {
            $rejected_applications++;
        }
    }
    mysqli_stmt_close($stmt);
}

// Fetch student's CGPA from grades table
$cgpa = "N/A";
$grades_query = mysqli_prepare($conn, "SELECT AVG(gpa_or_marks) as avg_gpa FROM grades WHERE student_id = ?");
if ($grades_query) {
    mysqli_stmt_bind_param($grades_query, "i", $student_id);
    mysqli_stmt_execute($grades_query);
    $result = mysqli_stmt_get_result($grades_query);
    $grade_row = mysqli_fetch_assoc($result);
    if ($grade_row && $grade_row['avg_gpa']) {
        $cgpa = number_format((float)$grade_row['avg_gpa'], 2);
    }
    mysqli_stmt_close($grades_query);
}

// Set student name and registration number from logged-in student
if ($student_info && isset($student_info['name']) && !empty(trim($student_info['name']))) {
    $student_name = htmlspecialchars(trim($student_info['name']));
} else {
    $student_name = 'Student';
}

$student_reg = ($student_info && isset($student_info['reg_number'])) ? htmlspecialchars($student_info['reg_number']) : '';
if (empty($student_reg) && $student_info && isset($student_info['reg_number'])) {
    $student_reg = htmlspecialchars($student_info['reg_number']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <script src="https://cdn.tailwindcss.com"></script>
    <title>Student Dashboard - GCUH</title>

</head>

<body class="bg-gray-100">
    <!-- registration form -->
      <div id="registrationForm" class="hidden">
     <header class="shadow-md bg-white">
            <div class="container mx-auto flex items-center justify-between py-4 px-4">
                <a href="#" class="flex items-center">
                    <img src="images/GCUH.png" alt="GCUH" class="w-36">
                </a>
                <nav class="hidden lg:flex space-x-2 uppercase font-bold text-red-900">
                    <a href="index.php" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition">Home</a>
                    <a href="about.php" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition">About</a>
                    <div class="relative group">
                        <a href="#" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition flex items-center">
                            Scholarships
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M6 9l6 6 6-6" />
                            </svg>
                        </a>
                        <div class="absolute left-0 hidden group-hover:block bg-transparent shadow-xl rounded-md w-52 py-0 z-50 backdrop-blur-sm">
                            <a href="login form.php" class="block px-4 py-2 hover:bg-orange-600 hover:text-white transition rounded-md">GCUH Scholarship</a>
                            <a href="login form.php" class="block px-4 py-2 hover:bg-orange-600 hover:text-white transition rounded-md">Another Donor</a>
                        </div>
                    </div>
                    <a href="award.php" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition">Awards</a>
                    <a href="contact.php" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition">Contact</a>
                </nav>
                <div class="hidden lg:flex space-x-4">
                   
                </div>
                <div class="lg:hidden">
                    <button id="mobile-menu-button" class="text-gray-700 focus:outline-none">
        <i class="fa fa-bars text-2xl"></i>
      </button>
                </div>
            </div>
        </header>

   <div class="bg-gray-100 flex items-center justify-center min-h-screen">
  <form action="" method="post" class="bg-white w-150 p-8 rounded shadow-lg overflow-y-auto mt-5" style="width:600px;">
    <h1 class="text-3xl font-bold text-red-900 text-center  mb-5">Student Registration Form</h1>
    <div class="flex items-center border border-gray-400 rounded p-2 mb-4">
        <input type="text" name="fullname" placeholder="Full Name" required class="w-full focus:outline-none">
    </div>
     <div class="flex items-center border border-gray-400 rounded p-2 mb-4">
        <input type="text" name="rollnumber" placeholder="Roll Number" required class="w-full focus:outline-none">
    </div>
     <div class="flex items-center border border-gray-400 rounded p-2 mb-4">
          <input type="text" name="cnic" placeholder="CNIC (xxxxx-xxxxxxx-x)" maxlength="15" required class="w-full focus:outline-none">
      </div>
   <div class="flex items-center border border-gray-400 rounded p-2 mb-4">
          <input type="date" name="dob" required class="w-full focus:outline-none">
      </div>
<div class="flex items-center border border-gray-400 rounded p-2 mb-4">
          <select name="gender" required class="w-full focus:outline-none bg-white">
              <option value="" disabled selected>Gender</option>
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="other">Other</option>
          </select>
      </div>
  <div class="flex items-center border border-gray-400 rounded p-2 mb-4">
          <input type="email" name="email" placeholder="Email Address" required class="w-full focus:outline-none">
      </div>
   <div class="flex items-center border border-gray-400 rounded p-2 mb-4">
          <input type="text" name="phone" placeholder="Phone Number" required class="w-full focus:outline-none">
      </div>
   <div class="flex items-center border border-gray-400 rounded p-2 mb-4">
          <input type="text" name="username" placeholder="Username" required class="w-full focus:outline-none">
      </div>
  <div class="flex items-center border border-gray-400 rounded p-2 mb-4">
          <input type="password" name="password" placeholder="Password" required class="w-full focus:outline-none">
      </div>
    <div class="flex items-center border border-gray-400 rounded p-2 mb-4">
          <input type="password" name="cpassword" placeholder="Confirm Password" required class="w-full focus:outline-none">
      </div>
      <div class="flex items-center border border-gray-400 rounded p-2 mb-4">
          <select name="department" required class="w-full focus:outline-none bg-white">
              <option value="" disabled selected>Select Program / Department</option>
              <option value="IT">IT</option>
              <option value="CS">Computer Science</option>
              <option value="BBA">BBA</option>
              <option value="English">English</option>
          </select>
      </div>
<div class="flex items-center border border-gray-400 rounded p-2 mb-4">
          <input type="file" name="documents" class="w-full focus:outline-none">
      </div>
     <button type="submit"
          class="w-full bg-red-800 text-white p-3 rounded hover:bg-orange-500 mt-4">
          Submit Application
      </button>
            <p class="text-center mt-2 text-gray-500 cursor-pointer hover:text-red-800" onclick="closeRegistrationForm()">Cancel</p>

  </form>
</div>
</div>
 <!-- finish registration form -->

<!-- Any Other Donor Scholarship -->
<div class="hidden" id="OtherDonorScholarship">

  <header class="bg-white shadow-md fixed w-full z-10">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <div class="flex-shrink-0 flex items-center">
          <img src="images/logo.png" alt="GCUH Logo" class="h-10 w-10 mr-3">
          <span class="text-xl font-bold text-red-950">GCUH Student Dashboard</span>
        </div>
        <div class="flex items-center">
          <span class="text-gray-600 mr-4">
            Welcome, <strong class="text-red-900"><?php echo $student_name; ?></strong>
            <?php if ($student_reg): ?>
              <span class="text-sm">(<?php echo $student_reg; ?>)</span>
            <?php endif; ?>
          </span>
          <a href="student_logout.php" class="bg-red-800 text-white py-1 px-3 rounded-md text-sm font-medium hover:bg-orange-500 transition duration-150">
            Logout
          </a>
        </div>
      </div>
    </div>
  </header>


  <div class="flex pt-16">
  
    <aside class="w-72   bg-red-900 text-white h-screen shadow-lg flex-shrink-0"  >
      <div class="flex flex-col pt-10 px-4 space-y-6">
        <h2 class="text-2xl font-semibold text-white text-center">Student Dashboard</h2>

        <div class="back-to-dashboard-btn flex items-center p-3 rounded-lg hover:bg-red-800 cursor-pointer transition border-b border-red-700 mb-2">
          <span class="mr-2"></span>
          <h3 class="font-medium text-white">Dashboard</h3>
        </div>
       
        <div>
          <h3 class="text-lg font-medium text-white mb-2 border-b border-red-700 pb-1">Scholarships</h3>
          <ul class="space-y-2">
            <li class="DSA-btn flex items-center p-3 rounded-lg hover:bg-red-800 cursor-pointer transition">
              <span class="mr-2"></span> Own Scholarships
            </li>
            <li class="any-btn flex items-center p-3 rounded-lg hover:bg-red-800 cursor-pointer transition">
              <span class="mr-2"></span> Any Other Donor
            </li>
          </ul>
        </div>

     
        <div class="flex items-center p-3 rounded-lg hover:bg-red-800 cursor-pointer transition">
          <span class="mr-2"></span>
          <h3 class="font-medium text-white">Settings</h3>
        </div>

        <!-- Logout -->
        <a href="student_logout.php" class="flex items-center p-3 rounded-lg hover:bg-red-700 cursor-pointer transition">
          <span class="mr-2"></span>
          <h3 class="font-medium text-white">Log Out</h3>
        </a>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 ml-4 bg-gray-100 rounded-2xl h-screen overflow-y-auto p-8">
      <h1 class="text-4xl font-bold mb-8">Any Other Donor Scholarships</h1>
      <ul class="space-y-4 bg-white rounded-2xl p-6 shadow-lg text-lg">
  <li class="flex justify-between hover:text-red-800 transition">
    <a href="https://scholarship.hec.gov.pk/#/auth/login">• HEC (Benazir Undergraduate Scholarship)</a>
    <button onclick="openVideo('https://www.youtube.com/embed/URkFKlpjHbo?si=9JYKjS2g5LDt-mI6')" class="px-3 bg-red-900 text-white rounded-2x1">How to apply</button>
  </li>

  <li class="flex justify-between hover:text-red-800 transition">
    <a href="https://form-seef.com/">• Sindh Educational Endowment Fund (SEEF)</a>
    <button onclick="openVideo('https://www.youtube.com/embed/4IkDpQ2psgw?si=xt1Xv4ZC6Z6-KzTf')" class="px-3 bg-red-900 text-white rounded-2x1">How to apply</button>
  </li>

  <li class="flex justify-between hover:text-red-800 transition">
    <a href="https://www.pbm.gov.pk/">• Pakistan Bait-ul-Maal Scholarship</a>
    <button onclick="openVideo('https://www.youtube.com/embed/KyBk-pXDNfM?si=e2STZCd0wB1qD9u8')" class="px-3 bg-red-900 text-white rounded-2x1">How to apply</button>
  </li>

  <li class="flex justify-between hover:text-red-800 transition">
    <a href="">• Minority Affairs Scholarship</a>
    <button onclick="openVideo('https://www.youtube.com/embed/jkWDgHT9xMo?si=ZNQlRnFj5gsDT71U')" class="px-3 bg-red-900 text-white rounded-2x1">How to apply</button>
  </li>

  <li class="flex justify-between hover:text-red-800 transition">
    <a href="https://www.hec.gov.pk/english/scholarshipsgrants/IPHDFP5000F/Pages/default.aspx">• HEC Ingenious Scholarship for MPhil
<div id="videoModal" class="fixed inset-0 bg-black bg-opacity-50 hidden 
     flex justify-center items-center z-50">

  <div class="bg-white p-4 rounded-lg w-11/12 md:w-2/3 lg:w-1/2 relative">
    
    <!-- Close Button -->
    <button onclick="closeVideo()" 
      class="absolute top-2 right-2 text-red-600 text-2xl font-bold rounded-2x1">&times;</button>

    <!-- Video Frame -->
    <iframe id="videoFrame" class="w-full h-64 rounded"
      src=""
      allowfullscreen></iframe>
  </div>

</div>
, MS & PhD students</a>
    <button onclick="openVideo('https://www.youtube.com/embed/VAP3SOQVqsY?si=58eDFp4yXMt_fg2u')" class="px-3 bg-red-900 text-white rounded-2x1 ">How to apply</button>
  </li>

  <li class="flex justify-between hover:text-red-800 transition">
    <a href="https://memonfederation.org/">• All Pakistan Memon Jammat Scholarship</a>
    <button onclick="openVideo('')" class="px-3 bg-red-900 text-white rounded-2x1">How to apply</button>
  </li>
</ul>

    </div>
  </div>
</div>
 


<!-- Any Other Donor Scholarship Finish -->
<!-- DSA Scholarship Section -->
<div class="hidden" id="DSAscholarship">

  <header class="bg-white shadow-md fixed w-full z-10">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <div class="flex-shrink-0 flex items-center">
          <img src="images/logo.png" alt="GCUH Logo" class="h-10 w-10 mr-3">
          <span class="text-xl font-bold text-red-950">GCUH Student Dashboard</span>
        </div>
        <div class="flex items-center">
          <span class="text-gray-600 mr-4">
            Welcome, <strong class="text-red-900"><?php echo $student_name; ?></strong>
            <?php if ($student_reg): ?>
              <span class="text-sm">(<?php echo $student_reg; ?>)</span>
            <?php endif; ?>
          </span>
          <a href="student_logout.php" class="bg-red-800 text-white py-1 px-3 rounded-md text-sm font-medium hover:bg-orange-500 transition duration-150">
            Logout
          </a>
        </div>
      </div>
    </div>
  </header>


  <div class="flex pt-16">
   
    <aside class="w-72 bg-red-900 text-white h-screen shadow-lg flex-shrink-0">
      <div class="flex flex-col pt-10 px-4 space-y-6">
        <h2 class="text-2xl font-semibold text-white text-center">Student Dashboard</h2>

        <div class="back-to-dashboard-btn flex items-center p-3 rounded-lg hover:bg-red-800 cursor-pointer transition border-b border-red-700 mb-2">
         
          <h3 class="font-medium text-white">Dashboard</h3>
        </div>

       
        <div>
          <h3 class="text-lg font-medium text-white mb-2 border-b border-red-700 pb-1">Scholarships</h3>
          <ul class="space-y-2">
            <li class="DSA-btn flex items-center p-3 rounded-lg hover:bg-red-800 cursor-pointer transition">
              <span class="mr-2">🎓</span> Own Scholarships
            </li>
            <li class="any-btn flex items-center p-3 rounded-lg hover:bg-red-800 cursor-pointer transition">
              Any Other Donor
            </li>
          </ul>
        </div>

      
        <div class="flex items-center p-3 rounded-lg hover:bg-red-800 cursor-pointer transition">
          
          <h3 class="font-medium text-white">Settings</h3>
        </div>

       
        <a href="student_logout.php" class="flex items-center p-3 rounded-lg hover:bg-red-700 cursor-pointer transition">
          
          <h3 class="font-medium text-white">Log Out</h3>
        </a>
      </div>
    </aside>

 
    <div class="flex-1 ml-4 bg-gray-100 rounded-2xl h-screen overflow-y-auto p-8">
      <h1 class="text-4xl font-bold text-red-900 mb-3">DFSA Scholarships</h1>
      <div class="h-1 bg-orange-500 mb-8 w-[100%] max-w-[350px]"></div>
      <ul class="space-y-4 bg-white rounded-2xl p-6 shadow-lg">
        <li class="text-lg hover:text-red-900 transition"><a href="schlarship.php">• Need cum merit 100% (Fully funded)</a></li>
        <li class="text-lg hover:text-red-900 transition"><a href="schlarship.php">• Performance based scholarship</a></li>
        <li class="text-lg hover:text-red-900 transition"><a href="schlarship.php">• Need cum merit Hafiz-e- Kareem</a></li>
        <li class="text-lg hover:text-red-900 transition"><a href="schlarship.php">• Need cum merit special case</a></li>
        <li class="text-lg hover:text-red-900 transition"><a href="schlarship.php">• Need cum merit Alumni Association</a></li>
        <li class="text-lg hover:text-red-900 transition"><a href="schlarship.php">• Need cum merit 50% and 60% scholarships</a></li>
        <li class="text-lg hover:text-red-900 transition"><a href="schlarship.php">• GCUH Position Holder Scholarship</a></li>
      </ul>
    </div>
  </div>
</div>

  
   




</div>

    
</div></div></div>
</div> 


   
 

 <!-- DSA Scholarship finish  -->
    <!-- Dashboard -->
 <div id="student">

  <header class="bg-white shadow-md fixed w-full z-10">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <div class="flex-shrink-0 flex items-center">
          <img src="images/logo.png" alt="GCUH Logo" class="h-10 w-10 mr-3">
          <span class="text-xl font-bold text-red-950">GCUH Student Dashboard</span>
        </div>
        <div class="flex items-center">
          <span class="text-gray-600 mr-4">
            Welcome, <strong class="text-red-900"><?php echo $student_name; ?></strong>
            <?php if ($student_reg): ?>
              <span class="text-sm">(<?php echo $student_reg; ?>)</span>
            <?php endif; ?>
          </span>
          <a href="student_logout.php" class="bg-red-800 text-white py-1 px-3 rounded-md text-sm font-medium hover:bg-orange-500 transition duration-150">
            Logout
          </a>
        </div>
      </div>
    </div>
  </header>


  <div class="flex pt-16">
    
    
    <aside class="w-72 bg-red-900 text-white shadow-lg flex-shrink-0" style="height: 1000px;">
  <div class="flex flex-col pt-10 px-4 space-y-6">
    <h2 class="text-2xl font-semibold text-white text-center">Student Dashboard</h2>

    <div>
      <h3 class="text-lg font-medium text-white mb-2">Scholarships</h3>
      <ul class="space-y-2">
       <li class="DSA-btn flex items-center p-3 rounded-lg hover:bg-red-800 cursor-pointer transition">
  Own Scholarships
</li>
      
      <li class="any-btn flex items-center p-3 rounded-lg hover:bg-red-800 cursor-pointer transition">
   Any Other Donor
</li>
      </ul>
    </div>

  
    

  
    <div class="flex items-center p-2 rounded-lg hover:bg-red-800 cursor-pointer transition">
      
      <h3 class="font-medium text-white">Settings</h3>
    </div>

 
    <a href="student_logout.php" class="flex items-center p-2 rounded-lg hover:bg-red-700 cursor-pointer transition">
     
      <h3 class="font-medium text-white">Log Out</h3>
    </a>
  </div>
</aside>


        <main class="flex-1 p-6 overflow-y-auto bg-gray-100 dark:bg-gray-900">
      
      <!-- Student Info Display -->
      <div class="bg-white rounded-lg shadow p-4 mb-4">
        <h3 class="text-lg font-semibold text-gray-700 mb-3">Student Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <p class="text-gray-600 mb-2"><strong>Name:</strong> <span class="text-red-900 font-bold text-xl"><?php echo $student_name; ?></span></p>
            <?php if ($student_reg): ?>
              <p class="text-gray-600 mb-2"><strong>Registration Number:</strong> <span class="text-gray-800"><?php echo $student_reg; ?></span></p>
            <?php endif; ?>
            <?php if ($student_info && isset($student_info['department'])): ?>
              <p class="text-gray-600 mb-2"><strong>Department:</strong> <span class="text-gray-800"><?php echo htmlspecialchars($student_info['department']); ?></span></p>
            <?php endif; ?>
            <?php if ($student_info && isset($student_info['contact_email'])): ?>
              <p class="text-gray-600 mb-2"><strong>Email:</strong> <span class="text-gray-800"><?php echo htmlspecialchars($student_info['contact_email']); ?></span></p>
            <?php endif; ?>
          </div>
        </div>
      </div>
 
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 shadow rounded p-4">
          <h3 class="font-semibold text-gray-600">Total Scholarships Applied</h3>
          <p class="text-2xl font-bold text-red-900"><?php echo $total_applications; ?></p>
        </div>
        <div class="bg-white dark:bg-gray-800 shadow rounded p-4">
          <h3 class="font-semibold text-gray-600">Approved</h3>
          <p class="text-2xl font-bold text-green-600"><?php echo $approved_applications; ?></p>
        </div>
        <div class="bg-white dark:bg-gray-800 shadow rounded p-4">
          <h3 class="font-semibold text-gray-600">Pending Applications</h3>
          <p class="text-2xl font-bold text-yellow-600"><?php echo $pending_applications; ?></p>
        </div>
        <div class="bg-white dark:bg-gray-800 shadow rounded p-4">
          <h3 class="font-semibold text-gray-600">Current CGPA</h3>
          <p class="text-2xl font-bold text-blue-600"><?php echo $cgpa; ?></p>
        </div>
      </div>

      <?php if ($approved_applications > 0): ?>
        <div class="bg-green-100 border-l-4 border-green-600 p-5 mb-4 rounded-lg shadow-md">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <span class="text-green-600 text-4xl font-bold">✓</span>
            </div>
            <div class="ml-4">
              <p class="text-base font-bold text-green-900">
                 Congratulations! You have <strong class="text-green-700 text-xl"><?php echo $approved_applications; ?></strong> approved scholarship<?php echo $approved_applications > 1 ? 's' : ''; ?>! 🎉
              </p>
              <p class="text-sm text-green-700 mt-1">Your scholarship application<?php echo $approved_applications > 1 ? 's have' : ' has'; ?> been successfully approved.</p>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <div class="bg-white dark:bg-gray-800 shadow rounded p-4 mb-6 overflow-x-auto">
        <h2 class="text-xl font-semibold text-red-900 mb-4">My Scholarship Applications</h2>
        <div class="h-1 bg-orange-500 mb-4 w-[100%] max-w-[350px]"></div>
        <table class="min-w-full border-collapse">
          <thead>
            <tr class="bg-gray-50">
              <th class="border-b p-3 text-left font-semibold">Scholarship Name</th>
              <th class="border-b p-3 text-left font-semibold">Type</th>
              <th class="border-b p-3 text-left font-semibold">Funding</th>
              <th class="border-b p-3 text-left font-semibold">Status</th>
              <th class="border-b p-3 text-left font-semibold">Date Submitted</th>
              <th class="border-b p-3 text-left font-semibold">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($applications) > 0): ?>
              <?php foreach ($applications as $app): ?>
                <?php 
                // Highlight approved applications
                $row_class = 'hover:bg-gray-100 dark:hover:bg-gray-700';
                $status_clean = strtolower(trim($app['status']));
                if ($status_clean == 'approved') {
                  $row_class = 'bg-green-50 hover:bg-green-100 border-l-4 border-green-500';
                }
                ?>
                <tr class="<?php echo $row_class; ?>">
                  <td class="p-3 font-medium">
                    <?php echo htmlspecialchars($app['sch_name']); ?>
                    <?php if ($status_clean == 'approved'): ?>
                      <span class="ml-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-500 text-white">
                        <span class="mr-1">✓</span> APPROVED
                      </span>
                    <?php endif; ?>
                  </td>
                  <td class="p-3 text-gray-600"><?php echo htmlspecialchars($app['sch_type']); ?></td>
                  <td class="p-3 text-gray-600"><?php echo htmlspecialchars($app['percent_funded']); ?>%</td>
                  <td class="p-3">
                    <?php 
                    $status_clean_check = strtolower(trim($app['status']));
                    $status_class = '';
                    $status_icon = '';
                    if ($status_clean_check == 'approved') {
                      $status_class = 'bg-green-600 text-white shadow-lg';
                      $status_icon = '✓';
                    } elseif ($status_clean_check == 'rejected') {
                      $status_class = 'bg-red-600 text-white';
                      $status_icon = '✗';
                    } else {
                      $status_class = 'bg-yellow-500 text-white';
                      $status_icon = '';
                    }
                    ?>
                    <span class="px-4 py-2 rounded-full text-sm font-bold <?php echo $status_class; ?> inline-flex items-center gap-1">
                      <span class="text-xl"><?php echo $status_icon; ?></span>
                      <span><?php echo htmlspecialchars(strtoupper(trim($app['status']))); ?></span>
                    </span>
                  </td>
                  <td class="p-3 text-gray-600"><?php echo date('M d, Y', strtotime($app['date_submitted'])); ?></td>
                  <td class="p-3">
                    <?php if (!empty($app['supporting_docs'])): ?>
                      <a href="<?php echo htmlspecialchars($app['supporting_docs']); ?>" target="_blank" 
                         class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition text-sm">
                        View Docs
                      </a>
                    <?php else: ?>
                      <span class="text-gray-400 text-sm">-</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="p-8 text-center text-gray-500">
                  <p class="mb-2">No scholarship applications found.</p>
                  <p class="text-sm">Apply for a scholarship to get started!</p>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      
   
      <div class="bg-white dark:bg-gray-800 shadow rounded p-4">
        <h2 class="text-xl font-semibold text-red-900 mb-4">Announcements</h2>
        <div class="h-1 bg-orange-500 mb-4 w-[100%] max-w-[350px]"></div>
        <ul class="space-y-2">
          <li class="p-2 border-b border-gray-200">
            <p class="font-semibold text-red-900">New Scholarship Applications Open</p>
            <p class="text-sm text-gray-600">Applications for Spring 2025 scholarships are now open. Deadline: December 15, 2025</p>
          </li>
          <li class="p-2 border-b border-gray-200">
            <p class="font-semibold text-red-900">Scholarship Workshop</p>
            <p class="text-sm text-gray-600">Join us for an informative workshop on scholarship application procedures on November 30, 2025</p>
          </li>
          <li class="p-2">
            <p class="font-semibold text-red-900">Document Submission Reminder</p>
            <p class="text-sm text-gray-600">Please ensure all required documents are submitted before the deadline for timely processing.</p>
          </li>
        </ul>
      </div>
    </main>
  </div>
</div>





<script>

  const dsaBtns = document.querySelectorAll(".DSA-btn");
  const anyBtns = document.querySelectorAll(".any-btn");
  const dsaSection = document.getElementById("DSAscholarship");
  const otherSection = document.getElementById("OtherDonorScholarship");
  const studentDashboard = document.getElementById("student");
  const apply = document.getElementById("nowbtn");
  const form = document.getElementById("registrationForm");
  const applyone = document.getElementById("anybtn");
  const anchor = document.getElementById("anchorapply");

  
  dsaBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      dsaSection.classList.remove("hidden"); 
      otherSection.classList.add("hidden"); 
      studentDashboard.classList.add("hidden"); 
      form.classList.add("hidden");
    });
  });


  anyBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      otherSection.classList.remove("hidden"); 
      dsaSection.classList.add("hidden");      
      studentDashboard.classList.add("hidden"); 
      form.classList.add("hidden");
    });
  });


  if(apply) apply.onclick = () => {
    form.classList.remove("hidden"); 
    otherSection.classList.add("hidden");  
    studentDashboard.classList.add("hidden"); 
    dsaSection.classList.add("hidden");  
  }
  if(applyone) applyone.onclick = () => {
    form.classList.remove("hidden"); 
    otherSection.classList.add("hidden");  
    studentDashboard.classList.add("hidden"); 
    dsaSection.classList.add("hidden");  
  }
  if(anchor) anchor.onclick = () => {
    form.classList.remove("hidden"); 
    otherSection.classList.add("hidden");  
    studentDashboard.classList.add("hidden"); 
    dsaSection.classList.add("hidden");  
  }

  // Back to dashboard functionality
  const backToDashboardBtns = document.querySelectorAll(".back-to-dashboard-btn");
  backToDashboardBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      studentDashboard.classList.remove("hidden");
      dsaSection.classList.add("hidden");
      otherSection.classList.add("hidden");
      form.classList.add("hidden");
    });
  });

  function openVideo(link) {
  document.getElementById("videoModal").classList.remove("hidden");
  document.getElementById("videoFrame").src = link;
}

function closeVideo() {
  document.getElementById("videoModal").classList.add("hidden");
  document.getElementById("videoFrame").src = "";
}

  // Close registration form function
  function closeRegistrationForm() {
    const form = document.getElementById("registrationForm");
    if(form) {
      form.classList.add("hidden");
      studentDashboard.classList.remove("hidden");
    }
  }
</script>

<?php
// Close database connection
mysqli_close($conn);
?>




</body>

</html>