<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - GCUH Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include 'css/style.css.php'; ?>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-white rounded-lg shadow-2xl overflow-hidden">
        
        <div class="bg-primary p-6 text-center">
            <img src="images/bg.png" alt="" width="40" height="40">

            <h1 class="text-2xl font-bold text-white mt-3">Admin Panel</h1>
            <p class="text-sm text-gray-200">Government College University Hyderabad</p>
        </div>

        <form action="admin_auth.php" method="POST" class="p-8">
            <h2 class="text-xl font-semibold text-gray-700 mb-6">Administrator Login</h2>

            <?php if (isset($_GET['error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                    <span class="block sm:inline">Invalid Username or Password.</span>
                </div>
            <?php endif; ?>

            <div class="mb-4">
                <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-accent" 
                    required>
            </div>

            <div class="mb-6">
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline border-accent" 
                    required>
            </div>

            <div class="flex items-center justify-between">
                <button 
                    type="submit" 
                    class="bg-primary hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-150"
                >
                    Sign In
                </button>
                <a class="inline-block align-baseline font-bold text-sm text-primary hover:text-red-700" href="index.php">
                    Forgot Password?
                </a>
            </div>
        </form>
    </div>

</body>
</html>