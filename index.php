<?php
$title = "Marshep Ollo | Web Developer & IoT Enthusiast";
$desc  = "Portofolio resmi Marshep Ollo — Mahasiswa Sistem Telekomunikasi UPI Purwakarta, Web Developer, dan pengembang sistem IoT. Fokus pada inovasi digital, otomasi, dan pengembangan web modern.";
$url   = "https://ollo.my.id";
$image = "https://avatars.githubusercontent.com/u/105539421?v=4";

$navs = [
  ["id" => "about", "name" => "Tentang"],
  ["id" => "journey", "name" => "Riwayat"],
  ["id" => "services", "name" => "Layanan"],
  ["id" => "skills", "name" => "Keahlian"],
  ["id" => "projects", "name" => "Proyek"],
  ["id" => "pdfs", "name" => "Dokumen"],
  ["id" => "contact", "name" => "Kontak"],
];

$timeline = [
  ["year" => "2023", "title" => "Mahasiswa Sistem Telekomunikasi", "place" => "UPI Purwakarta", "desc" => "Mendalami Web Development, IoT, dan jaringan."],
  ["year" => "2020", "title" => "Siswa SMAN 2 Cikarang Utara", "place" => "Bekasi", "desc" => "Mengembangkan kemampuan coding dan desain web."],
  ["year" => "2017", "title" => "Siswa SMPN 2 Cikarang Utara", "place" => "Bekasi", "desc" => "Awal belajar coding menggunakan HTML & PHP sederhana."],
];

$services = [
  ["title" => "Web Development", "desc" => "Membangun website modern dan responsif dengan teknologi terkini.", "icon" => "fa-solid fa-globe"],
  ["title" => "Backend System", "desc" => "Mengelola API dan sistem otomatis berbasis server.", "icon" => "fa-solid fa-server"],
  ["title" => "IoT Automation", "desc" => "Membangun sistem NodeMCU dengan sensor otomatis.", "icon" => "fa-solid fa-microchip"],
];

$skills = [
  ["title" => "Vue.js", "icon" => "fa-brands fa-vuejs"],
  ["title" => "Tailwind", "icon" => "fa-solid fa-wind"],
  ["title" => "PHP", "icon" => "fa-brands fa-php"],
  ["title" => "Node.js", "icon" => "fa-brands fa-node-js"],
  ["title" => "Javascript", "icon" => "fa-brands fa-js"],
  ["title" => "Java", "icon" => "fa-brands fa-java"],
  ["title" => "Bootstrap", "icon" => "fa-brands fa-bootstrap"],
  ["title" => "CSS", "icon" => "fa-brands fa-css3"],
  ["title" => "Python", "icon" => "fa-brands fa-python"],
  ["title" => "MySQL", "icon" => "fa-solid fa-database"],
  ["title" => "IoT", "icon" => "fa-solid fa-microchip"],
];

$projects = [
  ["title" => "Pacific-Pedia.co.id", "description" => "SMM Panel profesional dengan API & deposit system.", "image" => "https://images.unsplash.com/photo-1581090700227-1e37b190418e?auto=format&fit=crop&w=800&q=80", "link" => "https://pacific-pedia.co.id"],
  ["title" => "Premiumku.store", "description" => "Platform penjualan akun digital otomatis.", "image" => "https://images.unsplash.com/photo-1518779578993-ec3579fee39f?auto=format&fit=crop&w=800&q=80", "link" => "https://premiumku.store"],
  ["title" => "IoT Smart Parking", "description" => "Sistem parkir otomatis dengan NodeMCU & sensor IR.", "image" => "https://images.unsplash.com/photo-1614064642224-13b3bdc56c49?auto=format&fit=crop&w=800&q=80", "link" => "#"],
];

$pdfs = [
  ["title" => "Sertifikat AI Engineer", "link" => "#", "icon" => "fa-solid fa-brain", "desc" => "Pengenalan dan penerapan Artificial Intelligence"],
  ["title" => "Sertifikat Image Recognition", "link" => "#", "icon" => "fa-solid fa-image", "desc" => "Pelatihan pengenalan citra berbasis AI"],
  ["title" => "Sertifikat Keamanan Data Digital", "link" => "#", "icon" => "fa-solid fa-shield-halved", "desc" => "Keamanan dan privasi data digital"],
  ["title" => "Sertifikat Implementasi Kecerdasan AI", "link" => "#", "icon" => "fa-solid fa-robot", "desc" => "Implementasi sistem AI untuk aplikasi nyata"],
  ["title" => "Sertifikat Mindset Digital", "link" => "#", "icon" => "fa-solid fa-lightbulb", "desc" => "Pola pikir digital dan inovasi teknologi"],
  ["title" => "CV Marshep Ollo 2025", "link" => "#", "icon" => "fa-solid fa-id-card", "desc" => "Profil profesional dan pengalaman proyek"],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?></title>
  <meta name="description" content="<?= $desc ?>">
  <meta name="author" content="Marshep Ollo">
  <meta name="robots" content="index, follow">
  <meta name="keywords" content="Marshep Ollo, Web Developer, IoT, UPI Purwakarta, Vue.js, PHP, TailwindCSS, Node.js, Teknologi Digital, Portfolio, Developer Indonesia">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= $title ?>">
  <meta property="og:description" content="<?= $desc ?>">
  <meta property="og:image" content="<?= $image ?>">
  <meta property="og:url" content="<?= $url ?>">
  <meta property="og:site_name" content="Marshep Ollo Portfolio">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= $title ?>">
  <meta name="twitter:description" content="<?= $desc ?>">
  <meta name="twitter:image" content="<?= $image ?>">
  <link rel="icon" type="image/png" href="<?= $image ?>">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome (jsDelivr) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css"/>

  <style>
    html { scroll-behavior: smooth; font-family: 'Plus Jakarta Sans', sans-serif; }
    .fade-in { opacity:0; transform:translateY(30px); transition:all .8s ease-out; }
    .fade-in.show { opacity:1; transform:translateY(0); }

    /* Mobile Menu Animation */
    #mobileMenu { 
      transition: all 0.3s ease-in-out; 
      transform-origin: top; 
    }
    #mobileMenu.hidden { 
      opacity: 0; 
      transform: scaleY(0); 
      pointer-events: none;
    }
    #mobileMenu:not(.hidden) { 
      opacity: 1; 
      transform: scaleY(1); 
    }

    /* Icon Rotate Animation */
    .rotate { transform: rotate(180deg); transition: transform 0.3s ease; }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const obs = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('show'); });
      }, { threshold: 0.15 });
      document.querySelectorAll('.fade-in').forEach(el => obs.observe(el));

      const toggle = document.getElementById('menuToggle');
      const menu = document.getElementById('mobileMenu');
      const icon = toggle.querySelector('i');
      toggle.addEventListener('click', () => {
        menu.classList.toggle('hidden');
        icon.classList.toggle('fa-bars');
        icon.classList.toggle('fa-xmark');
        icon.classList.toggle('rotate');
      });
      document.querySelectorAll('#mobileMenu a').forEach(link => {
        link.addEventListener('click', () => menu.classList.add('hidden'));
      });
    });
  </script>
</head>

<body class="bg-gradient-to-b from-white via-gray-50 to-gray-100 text-gray-800 overflow-x-hidden">

<!-- HEADER -->
<header class="fixed top-4 left-1/2 -translate-x-1/2 z-50 w-[92%] md:w-[80%] rounded-2xl bg-white/60 backdrop-blur-md border border-white/30 shadow-[0_8px_30px_rgb(0,0,0,0.05)]">
  <div class="flex justify-between items-center py-3 px-6">
    <h1 class="text-xl md:text-2xl font-extrabold flex items-center gap-2 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-500 bg-clip-text text-transparent">
      <i class="fa-solid fa-code text-blue-500 animate-pulse"></i> Marshep Ollo
    </h1>

    <!-- Desktop Nav -->
    <nav class="hidden md:flex gap-6 font-medium text-gray-700">
      <?php foreach($navs as $n): ?>
        <a href="#<?= $n['id'] ?>" class="relative hover:text-blue-600 group transition"><?= $n['name'] ?>
          <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-gradient-to-r from-blue-600 to-purple-600 transition-all duration-300 group-hover:w-full"></span>
        </a>
      <?php endforeach; ?>
    </nav>

    <!-- Hamburger -->
    <button id="menuToggle" class="md:hidden text-2xl text-gray-700 hover:text-blue-600 focus:outline-none transition">
      <i class="fa-solid fa-bars"></i>
    </button>
  </div>

  <!-- Mobile Menu -->
  <nav id="mobileMenu" class="hidden flex-col gap-4 text-center py-4 border-t border-gray-200 bg-white/80 backdrop-blur-md md:hidden">
    <?php foreach($navs as $n): ?>
      <a href="#<?= $n['id'] ?>" class="block text-gray-700 hover:text-blue-600 font-medium transition">
        <?= $n['name'] ?>
      </a>
    <?php endforeach; ?>
  </nav>
</header>

<!-- HERO -->
<section class="fade-in flex flex-col items-center justify-center text-center min-h-screen pt-28 pb-20 px-6 bg-gradient-to-b from-blue-50 to-white">
  <img src="<?= $image ?>" class="w-36 h-36 md:w-44 md:h-44 rounded-full shadow-xl mb-6 border-4 border-blue-500/30" alt="Marshep Ollo"/>
  <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-3">Halo, Saya 
    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">Marshep Ollo</span>
  </h2>
  <p class="text-lg text-gray-600 max-w-2xl mb-8">
    Mahasiswa <b>Sistem Telekomunikasi UPI Purwakarta</b> & <b>Web Developer</b> berfokus pada 
    <span class="text-blue-600 font-semibold">inovasi digital</span> dan <b>otomasi IoT</b>.
  </p>
  <div class="flex gap-4 flex-wrap justify-center">
    <a href="#projects" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-full shadow hover:scale-105 transition font-medium">
      <i class="fa-solid fa-rocket mr-2"></i>Lihat Proyek
    </a>
    <a href="#journey" class="px-8 py-3 border border-blue-600 text-blue-600 rounded-full hover:bg-blue-50 hover:scale-105 transition font-medium">
      <i class="fa-solid fa-timeline mr-2"></i>Perjalanan Saya
    </a>
  </div>
</section>

<section id="about" class="fade-in py-20 bg-white border-t border-gray-100">
  <div class="container mx-auto px-6 flex flex-col md:flex-row items-center gap-10">
    <div class="md:w-1/2 flex justify-center"><img src="/ollo.jpg" class="rounded-2xl shadow-lg object-cover w-60 h-60 sm:w-72 sm:h-72 md:w-[380px] md:h-[380px]" alt="Marshep Ollo"></div>
    <div class="md:w-1/2 text-center md:text-left">
      <h3 class="text-3xl font-bold mb-4 text-gray-900">Tentang Saya</h3>
      <p class="text-gray-600 mb-4 leading-relaxed">Saya pengembang web full-stack yang fokus pada sistem otomatis dan tampilan modern. Berpengalaman dengan <b>Vue.js</b>, <b>TailwindCSS</b>, <b>Node.js</b>, dan <b>PHP</b>.</p>
      <p class="text-gray-600 leading-relaxed">Awal belajar coding di <b>SMPN 2 Cikarang Utara</b>, lanjut mengembangkan skill web di <b>SMAN 2 Cikarang Utara</b>, dan kini fokus di <b>UPI Purwakarta</b> mendalami IoT, jaringan, dan sistem digital.</p>
    </div>
  </div>
</section>

<section id="journey" class="fade-in py-24 bg-gradient-to-b from-gray-50 via-white to-gray-50">
  <div class="container mx-auto px-6">
    <h3 class="text-4xl font-bold text-center mb-14 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
      <i class="fa-solid fa-route mr-2"></i> Perjalanan Saya
    </h3>

    <div class="relative max-w-4xl mx-auto">
      <!-- Garis tengah -->
      <div class="absolute left-1/2 -translate-x-1/2 w-1 h-full bg-gradient-to-b from-blue-500 via-purple-500 to-pink-500 rounded-full"></div>

      <?php foreach ($timeline as $index => $t): ?>
      <div class="relative mb-16 flex flex-col md:flex-row items-center md:justify-between <?= $index % 2 === 0 ? 'md:flex-row-reverse' : '' ?>">
        <!-- Titik -->
        <div class="z-10 flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg">
          <i class="fa-solid fa-graduation-cap text-lg"></i>
        </div>

        <!-- Card -->
        <div class="bg-white shadow-lg rounded-2xl p-6 md:w-[45%] mt-6 md:mt-0 border border-gray-100 hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
          <h4 class="text-xl font-semibold text-gray-900 mb-1">
            <?= $t['year'] ?> — <?= $t['title'] ?>
          </h4>
          <p class="text-sm text-blue-600 font-medium mb-2"><?= $t['place'] ?></p>
          <p class="text-gray-600 text-sm leading-relaxed"><?= $t['desc'] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<section id="services" class="fade-in py-20 bg-white border-t border-gray-100 text-center">
  <div class="container mx-auto px-6">
    <h3 class="text-3xl font-bold mb-8 text-gray-900">Layanan Saya</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <?php foreach($services as $s): ?>
        <div class="bg-gradient-to-b from-gray-50 to-white p-8 rounded-2xl shadow hover:shadow-lg transition hover:-translate-y-1">
          <i class="<?= $s['icon'] ?> text-4xl text-blue-600 mb-4"></i>
          <h4 class="text-lg font-semibold mb-2"><?= $s['title'] ?></h4>
          <p class="text-gray-500 text-sm"><?= $s['desc'] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="skills" class="fade-in py-20 bg-gradient-to-r from-gray-50 via-white to-gray-50">
  <div class="container mx-auto px-6 text-center">
    <h3 class="text-3xl font-bold mb-10 text-gray-900">Tech Stack & Keahlian</h3>
    <div class="flex flex-wrap justify-center gap-5 max-w-4xl mx-auto">
      <?php foreach($skills as $sk): ?>
        <div class="flex flex-col items-center bg-white p-5 w-32 rounded-xl shadow hover:shadow-blue-100 hover:-translate-y-1 transition">
          <i class="<?= $sk['icon'] ?> text-3xl text-blue-600 mb-2"></i>
          <span class="font-semibold text-sm"><?= $sk['title'] ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="projects" class="fade-in py-20 container mx-auto px-6">
  <h3 class="text-3xl font-bold text-center mb-10 text-gray-900">Proyek Terbaru</h3>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php foreach($projects as $p): ?>
      <div class="bg-white rounded-2xl overflow-hidden shadow hover:shadow-lg transition hover:-translate-y-1 group">
        <img src="<?= $p['image'] ?>" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-700" alt="<?= $p['title'] ?>">
        <div class="p-6 text-left">
          <h4 class="text-lg font-semibold text-gray-900 mb-2"><?= $p['title'] ?></h4>
          <p class="text-gray-600 text-sm mb-3"><?= $p['description'] ?></p>
          <a href="<?= $p['link'] ?>" target="_blank" class="text-blue-600 hover:text-purple-600 font-medium text-sm"><i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Lihat Selengkapnya</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section id="pdfs" class="fade-in py-24 bg-gradient-to-b from-white via-gray-50 to-gray-100 text-center">
  <div class="container mx-auto px-6">
    <h3 class="text-3xl font-bold mb-6 text-gray-900">Sertifikat & Dokumen</h3>
    <p class="text-gray-500 mb-14 max-w-2xl mx-auto leading-relaxed">Berikut sertifikat pelatihan dan dokumen resmi yang saya peroleh di bidang <span class="text-blue-600 font-semibold">AI</span>, <span class="text-purple-600 font-semibold">keamanan digital</span>, dan <span class="text-blue-500 font-semibold">teknologi modern</span>.</p>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 justify-center">
      <?php foreach($pdfs as $pdf): ?>
        <div class="group bg-white/60 backdrop-blur-md border border-white/30 rounded-2xl shadow hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
          <div class="p-8 flex flex-col items-center text-center">
            <div class="text-blue-600 text-5xl mb-4 group-hover:text-purple-600 transition-all duration-300"><i class="<?= $pdf['icon'] ?>"></i></div>
            <h4 class="font-semibold text-gray-900 text-lg mb-2"><?= $pdf['title'] ?></h4>
            <p class="text-gray-500 text-sm mb-5 leading-relaxed"><?= $pdf['desc'] ?></p>
            <a href="<?= $pdf['link'] ?>" target="_blank" class="inline-block px-6 py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 text-white text-sm rounded-full font-medium shadow hover:scale-105 transition-transform"><i class="fa-solid fa-file-pdf mr-2"></i> Lihat Sertifikat</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="contact" class="fade-in bg-gradient-to-b from-gray-900 via-gray-800 to-black text-white text-center pt-20 pb-28 px-6">
  <h3 class="text-3xl font-bold mb-6">Mari Berkolaborasi</h3>
  <p class="text-gray-400 mb-8 max-w-xl mx-auto text-sm md:text-base leading-relaxed">Tertarik bekerja sama atau ingin berdiskusi seputar <span class="text-blue-400 font-medium">teknologi</span> & <span class="text-purple-400 font-medium">inovasi digital</span>? Hubungi saya melalui Whatsapp atau media sosial di bawah ini.</p>
  <a href="https://wa.me/62859106787561" target="_blank" class="inline-block px-10 py-3 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full font-medium text-white shadow-md hover:scale-105 transition-transform mb-10"><i class="fa-brands fa-whatsapp mr-2"></i> Chat WhatsApp</a>
  <div class="flex justify-center gap-6 text-2xl flex-wrap max-w-md mx-auto">
    <a href="https://youtube.com/@marshepollo" target="_blank" class="p-3 rounded-full bg-white/10 hover:bg-red-600 hover:text-white transition"><i class="fa-brands fa-youtube"></i></a>
    <a href="https://instagram.com/marshepollo" target="_blank" class="p-3 rounded-full bg-white/10 hover:bg-pink-500 hover:text-white transition"><i class="fa-brands fa-instagram"></i></a>
    <a href="https://tiktok.com/@marshepollo" target="_blank" class="p-3 rounded-full bg-white/10 hover:bg-black hover:text-white transition"><i class="fa-brands fa-tiktok"></i></a>
    <a href="https://github.com/mrshollo" target="_blank" class="p-3 rounded-full bg-white/10 hover:bg-gray-800 hover:text-white transition"><i class="fa-brands fa-github"></i></a>
    <a href="mailto:marshepollo@gmail.com" class="p-3 rounded-full bg-white/10 hover:bg-blue-600 hover:text-white transition"><i class="fa-solid fa-envelope"></i></a>
  </div>
</section>

<footer class="bg-black text-gray-400 py-10 text-center text-sm">
  <p class="mb-2">&copy; 2025 <b class="text-gray-200">Marshep Ollo</b> — Dibuat dengan 💙 menggunakan PHP & TailwindCSS</p>
  <p class="text-xs text-gray-500">Selalu berkembang untuk masa depan digital yang kreatif ⚡</p>
</footer>

</body>
</html>
