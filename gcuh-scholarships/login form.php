<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="font-oswald bg-gray-100">

    <header class="shadow-md ">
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
        </div>
    </header>

    <!-- Login Form -->
    <div class="flex items-center justify-center min-h-screen mt-4">
        <form action="login.php" method="POST" class="w-full max-w-md bg-white border border-gray-300 rounded-lg p-8 shadow-lg">
            <h1 class="text-4xl text-center font-bold text-red-900 mb-4">Login</h1>
            <img src="images/GCUH.png" class="w-32 mx-auto mb-4">
            <h2 class="text-center text-xl mb-6 text-red-900 bg-amber-400 font-semibold py-2 rounded">Applications Open</h2>
            <p class="text-center mb-4">Login (If You Are Already Registered)</p>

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
            <input type="password" placeholder="Password" name="password" required class="w-full border border-gray-400 rounded p-2 mb-4 focus:outline-none focus:ring-2 focus:ring-red-900">

            <div class="flex items-center mb-4">
                <input id="check" type="checkbox" class="w-4 h-4 mr-2">
                <label for="check" class="text-gray-700">Remember me</label>
            </div>

            <button type="submit" class="w-full bg-red-900 text-white py-2 rounded hover:bg-red-800 transition mb-4">Log In</button>

            <p class="text-center text-gray-700 mb-2">For Scholarship related information <a href="contact.php" class="text-red-800 font-semibold">Contact Us</a></p>
            <p class="text-center text-gray-700">Don't have an account? <a href="sinup form.php" class="text-red-800 font-semibold">Sign up</a></p>
        </form>
    </div>

    <footer class="bg-gray-100 text-red-950 py-6 mt-10 font-bold border-t-4 border-orange-500">
        <div class="container mx-auto flex flex-col lg:flex-row justify-between items-center px-4">
            <p>GC University Hyderabad, Kali Mori Hyderabad Sindh, Pakistan</p>
            <p>© 2025 All rights reserved - GCUH</p>
        </div>
    </footer>

</body>

</html>