<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GCUH - About Scholarships</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  
  <style>
    .animate-section {
      opacity: 0;
      transform: translateY(30px);
      transition: opacity 0.8s ease, transform 0.8s ease;
    }
    .animate-section.show {
      opacity: 1;
      transform: translateY(0);
    }

    
    .card:hover {
      transform: translateY(-5px) scale(1.02);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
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

<!-- Hero Section About -->
<section class="animate-section relative w-full overflow-hidden h-96 mt-6 flex flex-col lg:flex-row items-center px-4 lg:px-20 gap-6">
  <div class="lg:w-1/2 text-red-900">
    <h1 class="text-4xl font-bold mb-4">About Scholarships</h1>
    <p class="leading-relaxed text-justify">
     <span class="font-bold">GC University Hyderabad</span> offers various scholarship programs to help deserving and talented students pursue higher education without financial barriers. These scholarships aim to support academic excellence, foster personal development, and provide equal opportunities for all students. 
      <br><br>
      Students can apply for<span class="font-bold"> merit-based scholarships, need-based financial aid, and special category scholarships.</span> The application process is simple, transparent, and designed to ensure that every eligible student has the opportunity to benefit. Scholarships cover tuition fees, living expenses, and sometimes additional support for research or extracurricular activities.  
    </p>
  </div>
  <div class="lg:w-1/2">
    <img src="images/Untitssssled.jpg" class="w-full h-80 object-cover rounded shadow-lg animate-section">
  </div>
</section>

<section class="container mx-auto py-12 px-4">
<!-- GCUH 100% Scholarship -->
  <h2 class="text-3xl font-bold text-red-900 uppercase text-center mb-3 animate-section">GCUH 100% Scholarship</h2>
  <div class="h-1 bg-orange-500 mb-6 mx-auto w-[100%] max-w-[350px] animate-section"></div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div class="bg-white p-4 rounded shadow card animate-section">
      <img src="images/gcuh sch.jpg" class="w-full h-48 object-cover rounded mb-4">
      <p class="text-gray-700 text-justify">Full tuition fee scholarship for top-performing students of GCUH, encouraging academic excellence.</p>
    </div>
    <div class="bg-white p-4 rounded shadow card animate-section">
      <img src="images/gcuh sch1.jpg" class="w-full h-48 object-cover rounded mb-4">
      <p class="text-gray-700 text-justify">Support for talented students to cover educational expenses, including books and other learning resources.</p>
    </div>
    <div class="bg-white p-4 rounded shadow card animate-section">
      <img src="images/gcuh sch3.jpg" class="w-full h-48 object-cover rounded mb-4">
      <p class="text-gray-700 text-justify">Opportunity for students to focus on studies without financial stress, promoting holistic development.</p>
    </div>
  </div>
<!-- HEC Scholarship -->
  <h2 class="text-3xl font-bold text-red-900 uppercase text-center mb-3 animate-section">HEC Scholarship</h2>
  <div class="h-1 bg-orange-500 mb-6 mx-auto w-[100%] max-w-[350px] animate-section"></div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div class="bg-white p-4 rounded shadow card animate-section">
      <img src="images/hec.jpg" class="w-full h-48 object-cover rounded mb-4">
      <p class="text-gray-700 text-justify">Financial support from HEC to encourage higher education and academic excellence among students.</p>
    </div>
    <div class="bg-white p-4 rounded shadow card animate-section">
      <img src="images/hec1.jpg" class="w-full h-48 object-cover rounded mb-4">
      <p class="text-gray-700 text-justify">Covers tuition fees, research grants, and other learning necessities for deserving students.</p>
    </div>
    <div class="bg-white p-4 rounded shadow card animate-section">
      <img src="images/hec3.jpg" class="w-full h-48 object-cover rounded mb-4">
      <p class="text-gray-700 text-justify">Promotes equal opportunity and motivates students to achieve higher academic goals.</p>
    </div>
  </div>
 <!-- Bait-ul-Maal Scholarship -->
  <h2 class="text-3xl font-bold text-red-900 uppercase text-center mb-3 animate-section">Bait-ul-Maal Scholarship</h2>
  <div class="h-1 bg-orange-500 mb-6 mx-auto w-[100%] max-w-[350px] animate-section"></div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div class="bg-white p-4 rounded shadow card animate-section">
      <img src="images/bai sch1.jpg" class="w-full h-48 object-cover rounded mb-4">
      <p class="text-gray-700 text-justify">Provides financial aid to underprivileged students to continue their education without interruption.</p>
    </div>
    <div class="bg-white p-4 rounded shadow card animate-section">
      <img src="images/bai sch1.jpg" class="w-full h-48 object-cover rounded mb-4">
      <p class="text-gray-700 text-justify">Covers tuition, books, and living expenses for deserving students from low-income families.</p>
    </div>
    <div class="bg-white p-4 rounded shadow card animate-section">
      <img src="images/i sch3.jpg" class="w-full h-48 object-cover rounded mb-4">
      <p class="text-gray-700 text-justify">Ensures students remain focused on studies while reducing financial burden, fostering academic growth.</p>
    </div>
  </div>

</section>


<section class="container mx-auto py-2 px-4">

  <!-- HEADING -->
  <h1 class="text-4xl font-extrabold text-red-900 uppercase text-center mb-3" data-aos="fade-down">
    MISSION</span>
  </h1>
  <div class="h-1 bg-orange-500 mb-8 mx-auto w-[50%] max-w-[200px]" data-aos="fade-right"></div>

  <!-- PARAGRAPH -->
  <p class="text-center text-gray-700 max-w-3xl mx-auto mb-12 leading-relaxed" data-aos="fade-up">
  To provide financial services to deserving students to facilitate them to achieve their educational goals. This service is joint venture between students and the financial aid office which works on the objective that financial constraints should not be a barrier to quality education.
  </p>
</section>

<section class="container mx-auto py-2 px-4">

  <!-- HEADING -->
  <h1 class="text-4xl font-extrabold text-red-900 uppercase text-center mb-3" data-aos="fade-down">
    VISSION</span>
  </h1>
  <div class="h-1 bg-orange-500 mb-8 mx-auto w-[50%] max-w-[200px]" data-aos="fade-right"></div>

  <!-- PARAGRAPH -->
  <p class="text-center text-gray-700 max-w-3xl mx-auto mb-12 leading-relaxed" data-aos="fade-up">
  	GCUH strive to deliver exemplary services and financial resources that help students to remove financial barriers and allow them to find out best opportunity for higher education.
  </p>
</section>

<section class="container mx-auto py-2 px-4">

  <!-- HEADING -->
  <h1 class="text-4xl font-extrabold text-red-900 uppercase text-center mb-3" data-aos="fade-down">
   GOAL
  </h1>
  <div class="h-1 bg-orange-500 mb-8 mx-auto w-[50%] max-w-[200px]" data-aos="fade-right"></div>
  <h2 class="text-3xl  text-gray-800 uppercase text-center mb-2" data-aos="fade-down">
  GCUH is committed with following Goals: 
  </h2>
 

  <ul>
    <li class="text-2x1 text-gray-700 max-w-3x1 mx-auto mb-5 leading-relaxed" data-aos="fade-up">1.	To make sure that no one is dropping out of university due to financial constraints.</li>
    <li class="text-2x1 text-gray-700 max-w-3x1 mx-auto mb-5 leading-relaxed" data-aos="fade-up">2.	To provide counseling and assistance to incoming, continuing, graduating, and transferring students in meeting their financial needs</li>
    <li class="text-2x1 text-gray-700 max-w-3x1 mx-auto mb-5 leading-relaxed" data-aos="fade-up">3.	To provide assistance in completing the financial aid application.</li>
    <li class="text-2x1 text-gray-700 max-w-3x1 mx-auto mb-5 leading-relaxed" data-aos="fade-up">4.	To develop Part Time Employment Plans for students attending GCUH who are in need of earnings from employment to pursue their studies.</li>
    <li class="text-2x1 text-gray-700 max-w-3x1 mx-auto mb-5 leading-relaxed" data-aos="fade-up">5.	To conduct studies on the financial needs of students within the university</li>
    <li class="text-2x1 text-gray-700 max-w-3x1 mx-auto mb-5 leading-relaxed" data-aos="fade-up">6.	To find ways to raise funds for needy students from the private sector and non-profit organizations.</li>
    <li class="text-2x1 text-gray-700 max-w-3x1 mx-auto mb-5 leading-relaxed" data-aos="fade-up">7.	To cater the financial needs of the students with disabilities.</li>
    <li class="text-2x1 text-gray-700 max-w-3x1 mx-auto mb-5 leading-relaxed" data-aos="fade-up">8.	To act as a liaison between donor agencies (government, private sector, and non-profit organization) and needy students</li>

  </ul>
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

  // Animate sections on scroll
  const sections = document.querySelectorAll('.animate-section');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('show');
      }
    });
  }, { threshold: 0.2 });

  sections.forEach(section => observer.observe(section));
</script>

</body>
</html>
