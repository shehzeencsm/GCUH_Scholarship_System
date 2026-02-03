<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GCUH - Finance Department</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <style>
    
    .fade-up {
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.8s ease;
    }
    .fade-up.show {
      opacity: 1;
      transform: translateY(0);
    }

    /* Cards animation */
    .card-animate {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.6s ease;
    }
    .card-animate.show {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>
<body class="font-oswald bg-gray-100 text-gray-900">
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
    <div class="hidden lg:flex space-x-4">
      <a href="sinup form.php" class="px-4 py-2 bg-red-800 text-white rounded hover:bg-orange-500 transition">Sign Up</a>
      <a href="login form.php" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-orange-500 transition">Login</a>
    </div>
    <div class="lg:hidden">
      <button id="mobile-menu-button" class="text-gray-700 focus:outline-none">
        <i class="fa fa-bars text-2xl"></i>
      </button>
    </div>
  </div>
</header>

<section class="container mx-auto py-12 px-4">
  <h1 class="text-3xl font-extrabold text-red-950 uppercase text-center mt-16 mb-2 fade-up">
    Director OF <span class="text-red-950">Finance Aid</span>
  </h1>
  <div class="h-1 bg-orange-500 mb-10 mx-auto w-[100%] max-w-[350px] fade-up"></div>

  <!-- DIRECTOR of  CARDS -->
  <div class="grid grid-cols-1 gap-6">
    <div class="shadow-lg rounded-xl flex items-center py-4 px-6 card-animate">
      <img src="images/hakim_ali.jpg" class="w-24 h-24 object-cover rounded-md shadow">
      <div class="ml-20 w-1/2 text-center">
        <h2 class="text-xl font-bold text-red-900">Mr.Hakim Ali</h2>
      </div>
      <div class="ml-auto flex flex-col lg:flex-row items-center gap-20 text-right">
        <p class="font-semibold text-red-950 mr-5">example@gcuh.edu.pk</p>
        <p class="font-semibold text-red-950">(022) 0000000</p>
      </div>
    </div>
    <div class="shadow-lg rounded-xl flex items-center py-4 px-6 card-animate">
      <img src="images/hakim_ali.jpg" class="w-24 h-24 object-cover rounded-md shadow">
      <div class="ml-20 w-1/2 text-center">
        <h2 class="text-xl font-bold text-red-900">Mr.Hakim Ali</h2>
      </div>
      <div class="ml-auto flex flex-col lg:flex-row items-center gap-20 text-right">
        <p class="font-semibold text-red-950 mr-5">example@gcuh.edu.pk</p>
        <p class="font-semibold text-red-950">(022) 0000000</p>
      </div>
    </div>
    <div class="shadow-lg rounded-xl flex items-center py-4 px-6 card-animate">
      <img src="images/hakim_ali.jpg" class="w-24 h-24 object-cover rounded-md shadow">
      <div class="ml-20 w-1/2 text-center">
        <h2 class="text-xl font-bold text-red-900">Mr.Hakim Ali</h2>
      </div>
      <div class="ml-auto flex flex-col lg:flex-row items-center gap-20 text-right">
        <p class="font-semibold text-red-950 mr-5">example@gcuh.edu.pk</p>
        <p class="font-semibold text-red-950">(022) 0000000</p>
      </div>
    </div>
  </div>

  <h1 class="text-3xl font-extrabold text-red-950 uppercase text-center mt-16 mb-2 fade-up">
    Department OF <span class="text-red-950">Finance</span>
  </h1>
  <div class="h-1 bg-orange-500 mb-10 mx-auto w-[100%] max-w-[350px] fade-up"></div>

  <!-- DIRECTOR CARDS -->
  <div class="grid grid-cols-1 gap-6">
    <div class="shadow-lg rounded-xl flex items-center py-4 px-6 card-animate">
      <img src="images/hakim_ali.jpg" class="w-24 h-24 object-cover rounded-md shadow">
      <div class="ml-20 w-1/2 text-center">
        <h2 class="text-xl font-bold text-red-900">Mr.Hakim Ali</h2>
      </div>
      <div class="ml-auto flex flex-col lg:flex-row items-center gap-20 text-right">
        <p class="font-semibold text-red-950 mr-5">example@gcuh.edu.pk</p>
        <p class="font-semibold text-red-950">(022) 0000000</p>
      </div>
    </div>
    <div class="shadow-lg rounded-xl flex items-center py-4 px-6 card-animate">
      <img src="images/hakim_ali.jpg" class="w-24 h-24 object-cover rounded-md shadow">
      <div class="ml-20 w-1/2 text-center">
        <h2 class="text-xl font-bold text-red-900">Mr.Hakim Ali</h2>
      </div>
      <div class="ml-auto flex flex-col lg:flex-row items-center gap-20 text-right">
        <p class="font-semibold text-red-950 mr-5">example@gcuh.edu.pk</p>
        <p class="font-semibold text-red-950">(022) 0000000</p>
      </div>
    </div>
    <div class="shadow-lg rounded-xl flex items-center py-4 px-6 card-animate">
      <img src="images/hakim_ali.jpg" class="w-24 h-24 object-cover rounded-md shadow">
      <div class="ml-20 w-1/2 text-center">
        <h2 class="text-xl font-bold text-red-900">Mr.Hakim Ali</h2>
      </div>
      <div class="ml-auto flex flex-col lg:flex-row items-center gap-20 text-right">
        <p class="font-semibold text-red-950 mr-5">example@gcuh.edu.pk</p>
        <p class="font-semibold text-red-950">(022) 0000000</p>
      </div>
    </div>
  </div>

</section>

<footer class="bg-gray-100 text-red-950 py-6 mt-10 font-bold border-t-4 border-orange-500">
  <div class="container mx-auto flex flex-col lg:flex-row justify-between items-center px-4">
    <p>GC University Hyderabad, Kali Mori Hyderabad Sindh, Pakistan</p>
    <p>© 2025 All rights reserved - GCUH</p>
  </div>
</footer>

<script>
  // Fade-up headings on scroll
  const fadeElements = document.querySelectorAll('.fade-up');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if(entry.isIntersecting){
        entry.target.classList.add('show');
        observer.unobserve(entry.target);
      }
    });
  }, {threshold: 0.2});
  fadeElements.forEach(el => observer.observe(el));

  // Cards animate one by one on scroll
  const cards = document.querySelectorAll('.card-animate');
  const cardObserver = new IntersectionObserver(entries => {
    entries.forEach((entry, index) => {
      if(entry.isIntersecting){
        setTimeout(() => {
          entry.target.classList.add('show');
        }, index * 200); // delay each card by 200ms
        cardObserver.unobserve(entry.target);
      }
    });
  }, {threshold: 0.2});
  cards.forEach(card => cardObserver.observe(card));
</script>

</body>
</html>
