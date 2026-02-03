<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Awards Distribution - GCUH</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

  <!-- AOS Library for Animations -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
</head>

<body class="font-oswald bg-gray-100 text-gray-900">

<!-- HEADER -->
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

<!-- MAIN SECTION -->
<section class="container mx-auto py-16 px-4">

  <!-- HEADING -->
  <h1 class="text-4xl font-extrabold text-red-900 uppercase text-center mb-3" data-aos="fade-down">
     GCUH Awards</span>
  </h1>
  <div class="h-1 bg-orange-500 mb-8 mx-auto w-[100%] max-w-[350px]" data-aos="fade-right"></div>

  <!-- PARAGRAPH -->
  <p class="text-center text-gray-700 max-w-3xl mx-auto mb-12 leading-relaxed" data-aos="fade-up">
    GC University Hyderabad proudly recognizes the outstanding achievements of its students through various scholarship awards. These awards honor academic excellence, dedication, and support for underprivileged students.
  </p>

  <!-- GCUH AWARDS -->
  <h1 class="text-4xl font-extrabold text-red-900 uppercase text-center mb-3" data-aos="fade-down">
    Gcuh Check Distribution
  </h1>
  <div class="h-1 bg-orange-500 mb-8 mx-auto w-[100%] max-w-[350px]" data-aos="fade-right"></div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
    <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition transform hover:scale-105" data-aos="zoom-in">
      <img src="images/_DSC7738.JPG" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="text-xl font-bold text-red-900">Top Academic Performer</h3>
        <p class="text-gray-700 mt-2">Awarded to students with the highest GPA in their program.</p>
      </div>
    </div>
    <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition transform hover:scale-105" data-aos="zoom-in" data-aos-delay="100">
      <img src="images/bai sch2.jpg" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="text-xl font-bold text-red-900">Excellence in Research</h3>
        <p class="text-gray-700 mt-2">Recognizes outstanding research contributions by students.</p>
      </div>
    </div>
    <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition transform hover:scale-105" data-aos="zoom-in" data-aos-delay="200">
      <img src="images/bai sch1.jpg" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="text-xl font-bold text-red-900">Leadership Award</h3>
        <p class="text-gray-700 mt-2">Given to students demonstrating exceptional leadership skills.</p>
      </div>
    </div>
  </div>

  <!-- HEC AWARDS -->

  
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
    <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition transform hover:scale-105" data-aos="zoom-in">
      <img src="images/gcuh sch3.jpg" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="text-xl font-bold text-red-900">Merit-Based Award</h3>
        <p class="text-gray-700 mt-2">For students excelling academically on national level exams.</p>
      </div>
    </div>
    <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition transform hover:scale-105" data-aos="zoom-in" data-aos-delay="100">
      <img src="images/gcuh sch1.jpg" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="text-xl font-bold text-red-900">Research Grant Award</h3>
        <p class="text-gray-700 mt-2">Funding provided to students conducting high-quality research projects.</p>
      </div>
    </div>
    <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition transform hover:scale-105" data-aos="zoom-in" data-aos-delay="200">
      <img src="images/hec.jpg" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="text-xl font-bold text-red-900">Innovation Award</h3>
        <p class="text-gray-700 mt-2">Awarded for creative and innovative academic projects.</p>
      </div>
    </div>
  </div>

  <!-- BAIT-UL-MAAL AWARDS -->
  
 
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
    <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition transform hover:scale-105" data-aos="zoom-in">
      <img src="images/WhatsApp Image 2024-08-21 at 4.34.58 PM (1).jpeg" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="text-xl font-bold text-red-900">Financial Support Award</h3>
        <p class="text-gray-700 mt-2">Given to students from underprivileged backgrounds for tuition support.</p>
      </div>
    </div>
    <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition transform hover:scale-105" data-aos="zoom-in" data-aos-delay="100">
      <img src="images/WhatsApp Image 2024-08-21 at 4.34.58 PM.jpeg" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="text-xl font-bold text-red-900">Community Contribution Award</h3>
        <p class="text-gray-700 mt-2">For students giving back to the community through volunteer work.</p>
      </div>
    </div>
    <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition transform hover:scale-105" data-aos="zoom-in" data-aos-delay="200">
      <img src="images/WhatsApp Image 2024-08-21 at 4.35.16 PM.jpeg" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="text-xl font-bold text-red-900">Special Recognition Award</h3>
        <p class="text-gray-700 mt-2">Acknowledging extraordinary efforts despite financial challenges.</p>
      </div>
    </div>
  </div>

  <!-- INTERVIEW HIGHLIGHTS -->
  <h2 class="text-3xl font-bold text-center text-red-900 uppercase mt-16 mb-4" data-aos="fade-down">
    Interview <span class="text-yellow-800">Highlights</span>
  </h2>
  <div class="h-1 bg-orange-500 mb-10 mx-auto w-[100%] max-w-[300px]" data-aos="fade-right"></div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="bg-white rounded-xl shadow-xl overflow-hidden hover:shadow-2xl transition transform hover:scale-105" data-aos="flip-left">
      <img src="images/interview1.jpg" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="text-lg font-bold text-red-900">Interview with Top Scholar</h3>
        <p class="text-gray-700 mt-2">Insights from a top scholarship awardee about their journey and achievements.</p>
      </div>
    </div>
    <div class="bg-white rounded-xl shadow-xl overflow-hidden hover:shadow-2xl transition transform hover:scale-105" data-aos="flip-left" data-aos-delay="100">
      <img src="images/interview2.jpg" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="text-lg font-bold text-red-900">Donor Interaction</h3>
        <p class="text-gray-700 mt-2">A brief interaction with donors sharing guidance and motivational stories.</p>
      </div>
    </div>
    <div class="bg-white rounded-xl shadow-xl overflow-hidden hover:shadow-2xl transition transform hover:scale-105" data-aos="flip-left" data-aos-delay="200">
      <img src="images/interview3.jpg" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="text-lg font-bold text-red-900">Student Testimonials</h3>
        <p class="text-gray-700 mt-2">Students sharing their experiences and how scholarships helped them excel.</p>
      </div>
    </div>
  </div>

</section>

<!-- FOOTER -->
<footer class="bg-gray-100 text-red-950 py-6 mt-10 font-bold border-t-4 border-orange-500">
  <div class="container mx-auto flex flex-col lg:flex-row justify-between items-center px-4">
    <p>GC University Hyderabad, Kali Mori Hyderabad Sindh, Pakistan</p>
    <p>© 2025 All rights reserved - GCUH</p>
  </div>
</footer>

<!-- Initialize AOS -->
<script>
  AOS.init({
    duration: 1000,
    once: true,
  });
</script>

</body>
</html>
