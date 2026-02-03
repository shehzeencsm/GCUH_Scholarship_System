<header class="bg-white shadow-md border-b border-primary fixed w-full z-10">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0 flex items-center">
                    <img src="images/bg.png" alt="GCUH Logo" class="h-10 w-10 mr-3"> 
                    <span class="text-xl font-bold text-gray-800">GCUH Admin Dashboard</span>
                </div>
                
                <div class="flex items-center">
                    <span class="text-gray-600 mr-4">Welcome, <b><?php echo htmlspecialchars($_SESSION['admin_username']); ?></b></span>
                    <a href="admin_logout.php" class="bg-primary text-white py-1 px-3 rounded-md text-sm font-medium hover:bg-red-700 transition duration-150">
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </header>