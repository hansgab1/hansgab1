<?php
// Basic site info variables
$site_name = "Kendo's";
$phone_number = "0991-586-3963";
$phone_display = "(02) 9755 5568";
$email = "kendosfood@gmail.com";
$address = "Somewhere in Antipolo";
$open_hours = "Always open";
$year = date("Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KENDO’S Gallery · Unli Rice & Sizzlers</title>

  <!-- Tailwind & Icons -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="style.css">

  <!-- Custom Style Enhancements -->
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500&display=swap');

    :root {
      --primary: #d4a15f;
      --dark: #0d0d0d;
      --light: #f8f8f8;
      --accent: #1a1a1a;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--dark);
      color: var(--light);
    }

    h1, h2 {
      font-family: 'Playfair Display', serif;
    }

    /* GALLERY CARD */
    .gallery-item {
      position: relative;
      overflow: hidden;
      border-radius: 16px;
      background: #111;
      transition: transform .3s ease, box-shadow .3s ease;
    }

    .gallery-item:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 25px rgba(212, 161, 95, 0.25);
    }

    .gallery-item img {
      transition: transform .4s ease;
    }

    .gallery-item:hover img {
      transform: scale(1.08);
    }

    /* Hover Overlay */
    .gallery-item::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.45);
      opacity: 0;
      transition: opacity .3s ease;
    }

    .gallery-item:hover::after {
      opacity: 1;
    }

    .overlay-text {
      position: absolute;
      inset: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      opacity: 0;
      transition: opacity .3s ease;
      color: var(--light);
      font-weight: 600;
      font-size: 1.1rem;
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    .gallery-item:hover .overlay-text {
      opacity: 1;
    }
  </style>
</head>

<body class="overflow-x-hidden">

<!-- HEADER -->
<?php
echo '
<header id="header">
    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="menu1.php">Menu</a>
        <a href="gallery.php" class="text-[var(--primary)]">Gallery</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
    </nav>

    <div class="logo-container">
        <a href="index.php" class="logo">
            KENDO\'S
            <span class="logo-tagline">ANG SAYA KUMAIN, LAGING UNLI</span>
        </a>
    </div>

    <a href="tel:' . $phone_number . '" class="phone-link">
        <i class="fas fa-phone"></i> ' . $phone_number . '
    </a>

    <div class="hamburger" onclick="toggleMenu()">
        <div class="bar"></div>
        <div class="bar"></div>
        <div class="bar"></div>
    </div>
</header>
';
?>

<!-- HERO SECTION -->
<section class="relative h-[40vh] flex items-center justify-center text-center mt-[80px] rounded-xl mx-4 md:mx-12"
style="background: url('images/sizzler-hero.jpg') center/cover no-repeat;">
  <div class="absolute inset-0 bg-black/50 rounded-xl"></div>

  <div class="relative z-10 px-4">
    <h1 class="text-5xl md:text-6xl font-bold text-[var(--primary)] mb-2">Gallery</h1>
    <p class="text-gray-200 text-lg max-w-2xl mx-auto">
      Tuklasin ang init, amoy, at sarap ng bawat sizzling dish — mainit, masarap, at sulit sa KENDO’S!
    </p>
  </div>
</section>

<!-- GALLERY -->
<main class="gallery-page px-6 md:px-20 py-20">

  <div class="text-center mb-14">
    <h2 class="text-4xl font-bold text-[var(--primary)] mb-2">Gallery</h2>
    <p class="text-gray-300">Experience the sizzling and savory moments captured from Kendo's</p>
  </div>

  <div class="gallery-grid grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">

  <?php
  $galleryImages = [
    'imgs/crispypata.jpg',
    'imgs/karekare.jfif',
    'imgs/sisig.jfif',
    'imgs/petchay.png',
    'imgs/bbq.png',
    'imgs/chicken.png',
    'imgs/Wings 2.png',
    'imgs/pata.png',
    'imgs/Wings 1.png',
    'imgs/tao1.png',
    'imgs/536448996_778675054689341_2096195668878279968_n.jpg',
    'imgs/tao4.png',
    'imgs/tao2.png',
    'imgs/tao3.png',
    'imgs/tao5.png',
    'imgs/tao6.png',
    'imgs/tao7.png',
    'imgs/tao8.png',
    'imgs/tao9.png',
    'imgs/tao10.png',
    'imgs/tao11.png',
    'imgs/store1.png',
    'imgs/storelogo.png',
    'imgs/store2.png'




  ];

  foreach ($galleryImages as $img) {
      echo '
      <div class="gallery-item shadow-lg">
          <img src="'. $img .'" class="w-full h-64 object-cover" alt="Kendo\'s Dish">
          <div class="overlay-text">Kendo\'s Dish</div>
      </div>';
  }
  ?>

  </div>
</main>

<!-- FOOTER -->
<?php
echo '
<footer id="contact">
    <div class="footer-grid">
        <div class="footer-col">
            <h3>About Kendo\'s</h3>
            <p>Ang Kendos ay isang lugar kung saan ang pagkain ay masarap, masaya, at sulit. “Ang Saya Kumain, Laging Unli!”</p>
            <div class="social-links">
                <a href="https://www.facebook.com/KendosGrillHouse"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-tripadvisor"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h3>Quick Links</h3>
            <ul class="footer-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="menu1.php">Menu</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Contact Info</h3>
            <p><i class="fas fa-map-marker-alt"></i> '. $address .'</p>
            <p><i class="fas fa-phone"></i> '. $phone_display .'</p>
            <p><i class="fas fa-envelope"></i> '. $email .'</p>
            <p><i class="fas fa-clock"></i> '. $open_hours .'</p>
        </div>
    </div>

    <div class="copyright">
      &copy; '. $year .' '. $site_name .' · All Rights Reserved.
    </div>
</footer>
';
?>

</body>
</html>
