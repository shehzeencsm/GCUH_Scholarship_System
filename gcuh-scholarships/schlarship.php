<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>GCUH Scholarship Student Portal</title>
</head>
<body class="bg-gray-100">

<!-- Scholarship Dashboard Section -->
<div id="sc">
    <!-- Header -->
   <header class="bg-white shadow-md border-b border-primary fixed w-full z-10">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <div class="flex-shrink-0 flex items-center">
          <img src="images/logo.png" alt="GCUH Logo" class="h-10 w-10 mr-3">
          <span class="text-xl font-bold text-gray-800">GCUH Student Dashboard</span>
        </div>
        <div class="flex items-center">
          <span class="text-gray-600 mr-4">Welcome To Student Portal</span>
          <a href="admin_logout.php" class="bg-primary text-white py-1 px-3 rounded-md text-sm font-medium hover:bg-red-700 transition duration-150">
            Logout
          </a>
        </div>
      </div>
    </div>
  </header>


    <div class="flex pt-6">
        <!-- Sidebar -->
          <aside class="w-72 bg-red-900 text-white h-screen shadow-lg flex-shrink-0">
      <div class="flex flex-col pt-10 px-4 space-y-6">
        <h2 class="text-2xl font-semibold text-white text-center">Student Dashboard</h2>

       
        <div>
          <h3 class="text-lg font-medium text-white mb-2 border-b border-red-700 pb-1">Scholarships</h3>
          <ul class="space-y-2">
            <li id="DSA" class="flex items-center p-3 rounded-lg hover:bg-red-800 cursor-pointer transition">
              <span class="mr-2">🎓</span> Our Scholarships
            </li>
            <li id="any" class="flex items-center p-3 rounded-lg hover:bg-red-800 cursor-pointer transition">
              <span class="mr-2">💰</span> Any Other Donor
            </li>
          </ul>
        </div>

      
        <div class="flex items-center p-3 rounded-lg hover:bg-red-800 cursor-pointer transition">
          <span class="mr-2">⚙️</span>
          <h3 class="font-medium text-white">Settings</h3>
        </div>

       
        <div class="flex items-center p-3 rounded-lg hover:bg-red-700 cursor-pointer transition">
          <span class="mr-2">🚪</span>
          <h3 class="font-medium text-white">Log Out</h3>
        </div>
      </div>
    </aside>


        <!-- Main Content -->
        <div class="flex-1 mt-2 ml-4 mr-3 bg-gray-100 rounded-2xl h-screen overflow-y-auto p-8">
            <div id="dsaSection">
                <h1 class="text-3xl font-bold text-gray-800 text-center">
                    DSA Scholarship Program
                </h1>
                <p class="text-center text-gray-600 mt-3 max-w-2xl mx-auto">
                    The DSA Scholarship supports talented and deserving students by offering financial
                    assistance to make quality education accessible.
                </p>
                <h2 class="text-xl font-semibold text-gray-700 text-center mt-6">
                    Find the Best National & International Scholarships
                </h2>
                <p class="text-center text-gray-600 max-w-xl mx-auto">
                    Explore scholarships that provide full or partial funding to help students achieve
                    their academic goals.
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-10 max-w-5xl mx-auto">
                    <div class="bg-gray-200 border border-gray-300 p-4 rounded-xl shadow-sm">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Eligibility Criteria</h3>
                        <ul class="space-y-1 text-gray-700 text-sm">
                            <li>• Strong academic performance</li>
                            <li>• Financially deserving background</li>
                            <li>• Enrollment in an approved program</li>
                            <li>• Timely submission of required documents</li>
                        </ul>
                    </div>
                    <div class="bg-gray-200 border border-gray-300 p-4 rounded-xl shadow-sm">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Required Documents</h3>
                        <ul class="space-y-1 text-gray-700 text-sm">
                            <li>• CNIC / B-Form</li>
                            <li>• Guardian’s CNIC</li>
                            <li>• Recent Photograph</li>
                            <li>• Fee Challan Copy</li>
                            <li>• Latest Academic Transcript</li>
                        </ul>
                    </div>
                    <div class="bg-gray-200 border border-gray-300 p-4 rounded-xl shadow-sm">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Scholarship Benefits</h3>
                        <ul class="space-y-1 text-gray-700 text-sm">
                            <li>• Full or partial tuition coverage</li>
                            <li>• Monthly stipend for living expenses</li>
                            <li>• Access to mentoring programs</li>
                            <li>• Opportunities for international exposure</li>
                        </ul>
                    </div>
                    <div class="bg-gray-200 border border-gray-300 p-4 rounded-xl shadow-sm">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">How to Apply</h3>
                        <ul class="space-y-1 text-gray-700 text-sm">
                            <li>• Complete the online application form</li>
                            <li>• Upload required documents</li>
                            <li>• Submit before the deadline</li>
                            <li>• Wait for confirmation email</li>
                        </ul>
                    </div>
                </div>
                <div class="mt-6 flex justify-center">
                    <button >
                    <a href="registration form.php" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md text-lg transition inline-block text-center">
    Apply Now
</a>

                    </button>
                </div>
            </div>

            <div id="otherSection" class="hidden">
                <h1 class="text-3xl font-bold text-gray-800 text-center mb-6">
                    Any Other Donor Scholarships
                </h1>
                <ul class="space-y-4 bg-white rounded-2xl p-6 shadow-lg text-lg max-w-3xl mx-auto">
                    <li class="hover:text-red-800 transition"><a href="http://localhost/my%20project%20on%20code/schlarship.php">• HEC (Benazir Undergraduate Scholarship)</a></li>
                    <li class="hover:text-red-800 transition"><a href="http://localhost/my%20project%20on%20code/schlarship.php">• Sindh Educational Endowment Fund (SEEF)</a></li>
                    <li class="hover:text-red-800 transition"><a href="http://localhost/my%20project%20on%20code/schlarship.php">• Pakistan Bait-ul-Maal Scholarship</a></li>
                    <li class="hover:text-red-800 transition"><a href="http://localhost/my%20project%20on%20code/schlarship.php">• Minority Affairs Scholarship</a></li>
                    <li class="hover:text-red-800 transition"><a href="http://localhost/my%20project%20on%20code/schlarship.php">• HEC Ingenious Scholarship for MPhil, MS & PhD students</a></li>
                    <li class="hover:text-red-800 transition"><a href="http://localhost/my%20project%20on%20code/schlarship.php">• All Pakistan Memon Jammat Scholarship</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Registration Form -->
 <div class="hidden">
<div id="registrationForm" class=" fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
    <form action="" method="post" class="bg-white w-full max-w-lg p-8 rounded shadow-lg overflow-y-auto relative">
        <h1 class="text-3xl font-bold text-red-900 text-center mb-5">Student Registration Form</h1>
        <div class="flex flex-col space-y-4">
            <input type="text" name="fullname" placeholder="Full Name" required class="w-full border border-gray-400 rounded p-2 focus:outline-none">
            <input type="text" name="rollnumber" placeholder="Roll Number" required class="w-full border border-gray-400 rounded p-2 focus:outline-none">
            <input type="text" name="cnic" placeholder="CNIC (xxxxx-xxxxxxx-x)" maxlength="15" required class="w-full border border-gray-400 rounded p-2 focus:outline-none">
            <input type="date" name="dob" required class="w-full border border-gray-400 rounded p-2 focus:outline-none">
            <select name="gender" required class="w-full border border-gray-400 rounded p-2 focus:outline-none bg-white">
                <option value="" disabled selected>Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
            <input type="email" name="email" placeholder="Email Address" required class="w-full border border-gray-400 rounded p-2 focus:outline-none">
            <input type="text" name="phone" placeholder="Phone Number" required class="w-full border border-gray-400 rounded p-2 focus:outline-none">
            <input type="text" name="username" placeholder="Username" required class="w-full border border-gray-400 rounded p-2 focus:outline-none">
            <input type="password" name="password" placeholder="Password" required class="w-full border border-gray-400 rounded p-2 focus:outline-none">
            <input type="password" name="cpassword" placeholder="Confirm Password" required class="w-full border border-gray-400 rounded p-2 focus:outline-none">
            <select name="department" required class="w-full border border-gray-400 rounded p-2 focus:outline-none bg-white">
                <option value="" disabled selected>Select Program / Department</option>
                <option value="IT">IT</option>
                <option value="CS">Computer Science</option>
                <option value="BBA">BBA</option>
                <option value="English">English</option>
            </select>
            <input type="file" name="documents" class="w-full focus:outline-none">
            <button type="submit" class="w-full bg-red-900 text-white p-3 rounded hover:bg-red-800 mt-4">Submit Application</button>
            <p class="text-center mt-2 text-gray-500 cursor-pointer" onclick="closeForm()">Cancel</p>
        </div>
    </form>
</div>

<footer class="bg-gray-100 text-red-950 py-6 mt-10 font-bold border-t-4 border-orange-500">
    <div class="container mx-auto flex flex-col lg:flex-row justify-between items-center px-4">
        <p>GC University Hyderabad, Kali Mori Hyderabad Sindh, Pakistan</p>
        <p>© 2025 All rights reserved - GCUH</p>
    </div>
</footer>
</div>
<!-- JS -->
<script>
const applyBtn = document.getElementById('nowbtn'); // Apply Now button
const form = document.getElementById('registrationForm'); // Registration form
const scholarshipSection = document.getElementById('sc'); // Scholarship dashboard

// Show form
applyBtn.addEventListener('click', () => {
    form.classList.remove('hidden');           // Show form
    scholarshipSection.classList.add('hidden'); // Hide dashboard
});

// Close form
function closeForm() {
    form.classList.add('hidden');               // Hide form
    scholarshipSection.classList.remove('hidden'); // Show dashboard
}
</script>



</body>
</html>
