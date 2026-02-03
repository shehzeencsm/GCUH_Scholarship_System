<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sign up form</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>

    </style>
</head>

<body class="font-oswald bg-gray-100">
    <div>
        <header class="shadow-md">
  <div class="container mx-auto flex items-center justify-between py-4 px-4">
    <a href="#" class="flex items-center">
      <img src="images/GCUH.png" alt="GCUH" class="w-36">
    </a>
    <!-- <nav class="hidden lg:flex space-x-2 uppercase font-bold text-red-900">
      <a href="index.html" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition">Home</a>
      <a href="about.html" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition">About</a>
      <a href="#" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition">Scholarships</a>
      <a href="award.html" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition">Awards</a>
      <a href="contact.html" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition">Contact</a>
    </nav> -->

     <nav class="hidden lg:flex space-x-2 uppercase font-bold text-red-900">

  <a href="index.php" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition">Home</a>

  <a href="about.php" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition">About</a>

  <!-- ===== SCHOLARSHIPS DROPDOWN ADDED HERE ===== -->
  <div class="relative group">

    <a href="#" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition flex items-center">
      Scholarships
      <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M6 9l6 6 6-6" />
      </svg>
    </a>

    <!-- DROPDOWN MENU -->
    <div class="absolute left-0 hidden group-hover:block bg-transparent shadow-xl 
                rounded-md w-52 py-0 z-50 backdrop-blur-sm">

                <a href="login form.php"
   class="block px-4 py-2 hover:bg-orange-600 hover:text-white transition rounded-md">
   GCUH Scholarship
</a>


      <a href="login form.php"
         class="block px-4 py-2 hover:bg-orange-600 hover:text-white transition rounded-md">
        Another Donor
      </a>
    </div>

  </div>
  <!-- ===== END DROPDOWN ===== -->

  <a href="award.php" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition">Awards</a>

  <a href="contact.php" class="px-3 py-2 rounded-md hover:bg-orange-600 hover:text-white transition">Contact</a>

</nav>
    <!-- <div class="hidden lg:flex space-x-4">
      <a class="px-4 py-2 bg-red-800 text-white rounded hover:bg-orange-500 transition" href="sinup form.php">Sign In</a>
      
      <a class="px-4 py-2 bg-green-600 text-white rounded hover:bg-orange-500 transition" href="login form.php">Login</a>
    </div>
    <div class="lg:hidden">
      <button id="mobile-menu-button" class="text-gray-700 focus:outline-none">
        <i class="fa fa-bars text-2xl"></i>
      </button>
    </div> -->
  </div>
</header>
        <div class="flex items-center justify-center min-h-screen bg-gray-100 ">
            <form id="signupform" action="signup.php" method="POST" class="mt-5 mb-10 w-full max-w-md border border-gray-200 rounded-lg p-8 bg-white shadow-lg">
                <h1 class="text-4xl text-center font-bold text-red-900 mb-4">Sign Up</h1>
                <img src="images/GCUH.png" class="w-32 mx-auto mb-4">
                <h2 class="text-center text-xl mb-6 text-red-900 bg-amber-400 font-semibold py-2 rounded">
                    Applications Open
                </h2>

                <?php if (isset($_GET['error'])): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success'])): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <?php echo htmlspecialchars($_GET['success']); ?>
                    </div>
                <?php endif; ?>

                <input type="text" placeholder="Full Name" name="fullname" required class="w-full border border-gray-400 rounded p-2 mb-4 focus:outline-none focus:ring-2 focus:ring-red-900">
                <input type="text" placeholder="Roll Number" name="rollnumber" required class="w-full border border-gray-400 rounded p-2 mb-4 focus:outline-none focus:ring-2 focus:ring-red-900">
                <input type="text" placeholder="CNIC (xxxxx-xxxxxxx-x)" name="cnic" required pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}" title="Format: xxxxx-xxxxxxx-x" class="w-full border border-gray-400 rounded p-2 mb-4 focus:outline-none focus:ring-2 focus:ring-red-900">
                <input type="email" placeholder="Email Address (max 30 chars)" name="email" required maxlength="100" class="w-full border border-gray-400 rounded p-2 mb-4 focus:outline-none focus:ring-2 focus:ring-red-900">
                <input type="password" placeholder="Password (min. 6 characters)" name="password" required minlength="6" class="w-full border border-gray-400 rounded p-2 mb-4 focus:outline-none focus:ring-2 focus:ring-red-900">
                <input type="password" placeholder="Confirm Password" name="cpassword" required minlength="6" class="w-full border border-gray-400 rounded p-2 mb-4 focus:outline-none focus:ring-2 focus:ring-red-900">

                <p class="text-center mb-4 text-gray-700">
                    If you are already registered, <a href="login form.php" class="text-red-800 font-semibold hover:underline">Log In</a>
                </p>

                <div class="flex justify-center">
                    <button type="submit" class="bg-red-900 text-white px-6 py-2 rounded hover:bg-red-800 transition">Sign Up</button>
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


</body>

</html>