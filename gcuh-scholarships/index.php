<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GCUH</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <style>
    /* Fade-up animation for headings and cards only */
    .fade-up {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s ease-out;
    }
    .fade-up.show {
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
      <a class="px-4 py-2 bg-red-800 text-white rounded hover:bg-orange-500 transition" href="sinup form.php">Sign Up</a>
      
      <a class="px-4 py-2 bg-green-600 text-white rounded hover:bg-orange-500 transition" href="login form.php">Login</a>
    </div>
    <div class="lg:hidden">
      <button id="mobile-menu-button" class="text-gray-700 focus:outline-none">
        <i class="fa fa-bars text-2xl"></i>
      </button>
    </div>
  </div>
</header>


<!-- Hero Section -->
<div class="relative w-full overflow-hidden h-96">
  <img src="images/header.jpeg" class="w-full h-full object-cover">
<div class="absolute inset-0 bg-black bg-opacity-60"></div>
<div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
    <h1 class="text-4xl font-bold uppercase mb-3 drop-shadow-[0_4px_4px_rgba(0,0,0,0.9)] fade-up">
      <span class="text-red-950">GCUH</span>
      <span class="text-white">Scholarship</span>
    </h1>

    <!-- Paragraph -->
    <p class="text-gray-200 text-lg max-w-2xl drop-shadow-[0_4px_4px_rgba(0,0,0,0.9)] fade-up">
      <span class="text-red-950 font-bold">GC University Hyderabad</span> provides several scholarship opportunities 
      to support deserving and talented students, helping them pursue 
      quality education without financial barriers.
    </p>
  </div>
</div>


<!-- Vice Chancellor Message -->
<section class="container mx-auto my-10 px-4">
  <h2 class="text-3xl font-bold text-red-900 uppercase text-center mb-3 fade-up">Vice Chancellor of GCUH</h2>
  <div class="h-1 bg-orange-500 mb-6 mx-auto w-[100%] max-w-[350px] fade-up"></div>
  <div class="flex flex-col lg:flex-row gap-6 items-stretch">
    <div class="lg:w-1/2 fade-up">
      <img src="images/vc.jpeg" class="w-full rounded shadow-lg h-full object-cover">
    </div>
    <div class="lg:w-1/2 bg-black bg-opacity-80 text-white p-6 rounded flex flex-col justify-between fade-up">
      <div>
        <h3 class="text-2xl font-bold mb-4">Message</h3>
        <p class="leading-relaxed text-justify">It is a great honor and privilege to serve our esteemed institution, where a century-old legacy of excellence meets modern, forward-thinking education. Our focus remains on fostering intellectual growth, critical thinking, and leadership among our students. We strive to provide an environment that nurtures talent, encourages innovation, and prepares our graduates to make meaningful contributions to society. Through dedicated faculty, advanced facilities, and a commitment to holistic development, we continue to uphold the traditions of integrity, commitment, and academic distinction.</p>
      </div>
      <a href="about.php" class="mt-4 px-4 py-2 bg-red-800 hover:bg-red-700 rounded text-white self-start">View All</a>
    </div>
  </div>
</section>

<section class="container mx-auto my-10 px-4">
  <h2 class="text-3xl font-bold text-red-900 uppercase text-center mb-3 fade-up">Directorate of Financial Aid Office</h2>
  <div class="h-1 bg-orange-500 mb-6 mx-auto w-[100%] max-w-[350px] fade-up"></div>
  <div class="flex flex-col lg:flex-row gap-6 items-stretch">
  <div class="lg:w-1/2 bg-black bg-opacity-80 text-white p-6 rounded flex flex-col justify-between fade-up">
      <div>
        <h3 class="text-2xl font-bold mb-4">Message</h3>
        <p class="leading-relaxed text-justify">It is a great honor and privilege to serve our esteemed institution, where a century-old legacy of excellence meets modern, forward-thinking education. Our focus remains on fostering intellectual growth, critical thinking, and leadership among our students. We strive to provide an environment that nurtures talent, encourages innovation, and prepares our graduates to make meaningful contributions to society. Through dedicated faculty, advanced facilities, and a commitment to holistic development, we continue to uphold the traditions of integrity, commitment, and academic distinction.</p>
      </div>
      <a href="about.php" class="mt-4 px-4 py-2 bg-red-800 hover:bg-red-700 rounded text-white self-start">View All</a>
    </div>
    <div class="lg:w-1/2 fade-up">
      <img src="images/mrhakimali.jpg" class="w-full rounded shadow-lg  object-cover  h-full">
    </div>
    
  </div>
</section>


<!-- Directorate of Financial Aid -->
<section class="bg-gray-100 py-10">
  <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 px-4">

    <!-- Card 1 -->
    <div class="bg-white p-4 rounded-lg shadow-lg hover:shadow-xl transition duration-300 fade-up">
      <img src="images/My pic.jpg" 
           class="w-full h-64 object-cover rounded-md mb-4">
      <h3 class="text-xl font-semibold text-red-900 mb-2">
        Assistant Of Financial Aid
      </h3>
      <p class="text-gray-700 text-justify">
        "It is a great honor to serve our institution, with the dedicated support of 
        <span class="font-bold">Mr. Wahib Gul Silawat,</span>
        Assistant of Finance Aid, ensuring excellence in both academics and administration."
      </p>
    </div>

    <!-- Card 2 -->
    <div class="bg-white p-4 rounded-lg shadow-lg hover:shadow-xl transition duration-300 fade-up">
      <img src="images/WhatsApp Image 2025-11-28 at 10.59.26 AM.jpeg" 
           class="w-full h-64 object-cover rounded-md mb-4">
      <h3 class="text-xl font-semibold text-red-900 mb-2">
        Clerk Assistant Of Financial Aid
      </h3>
      <p class="text-gray-700 text-justify">
        "It is a great honor to serve our institution, with the dedicated support of 
        <span class="font-bold">Mr Kamran,</span> 
        Clerk of Finance Aid, ensuring excellence in both academics and administration."
      </p>
    </div>

    <!-- Card 3 -->
    <div class="bg-white p-4 rounded-lg shadow-lg hover:shadow-xl transition duration-300 fade-up">
      <img src="images/WhatsApp Image 2025-11-28 at 10.59.25 AM.jpeg" 
           class="w-full h-64 object-cover rounded-md mb-4">
      <h3 class="text-xl font-semibold text-red-900 mb-2">
        Clerk Assistant Of Financial Aid
      </h3>
      <p class="text-gray-700 text-justify">
        "It is a great honor to serve our institution, with the dedicated support of 
        <span class="font-bold">Miss Sania Memon,</span> 
        Clerk of Finance Aid, ensuring excellence in both academics and administration."
      </p>
    </div>

  </div>
</section>




<!-- Footer -->
<footer class="bg-gray-100 text-red-950 py-6 mt-10 font-bold border-t-4 border-orange-500">
  <div class="container mx-auto flex flex-col lg:flex-row justify-between items-center px-4">
    <p>GC University Hyderabad, Kali Mori Hyderabad Sindh, Pakistan</p>
    <p>© 2025 All rights reserved - GCUH</p>
  </div>
</footer>

<script>
  // Mobile menu toggle
  const mobileMenuBtn = document.getElementById("mobile-menu-button");
  const mobileMenu = document.getElementById("mobile-menu");

  mobileMenuBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
  });

  // Intersection Observer for fade-up animations (only headings and cards)
  const fadeElements = document.querySelectorAll('.fade-up');
  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach((entry, index) => {
      if(entry.isIntersecting){
        setTimeout(() => {
          entry.target.classList.add('show');
        }, index * 150); // sequential delay
        obs.unobserve(entry.target);
      }
    });
  }, {threshold: 0.2});

  fadeElements.forEach(el => observer.observe(el));
</script>

</body>
</html>
