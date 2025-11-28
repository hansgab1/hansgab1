<?php
// Basic site info variables
$site_name = "Kendo's";
$phone_number = "0991-586-3963";
$phone_display = "(02) 9755 5568";
$email = "kendosfood@gmail.com";
$address = "Somewhere in Antipolo";
$open_hours = "Always open";
$year = date("Y");
$facebook_link  = "https://www.facebook.com/KendosGrillHouse";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_name; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap');
        
        :root {
            --primary: #d4a15f;
            --primary-dark: #b88646;
            --dark: #0d0d0d;
            --light: #f8f8f8;
            --accent: #1a1a1a;
        }
    </style>
</head>
<body>
<?php
// Header
echo '
<header id="header">
    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="menu1.php">Menu</a>
        <a href="gallery.php">Gallery</a>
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

//menu
echo '
<section class="relative h-[45vh] flex items-center justify-center text-center mt-[80px] rounded-xl mx-4 md:mx-12"

  <div class="absolute inset-0 bg-black/50 rounded-xl"></div>

  <div class="relative z-10 px-4">
    <h1 class="text-5xl md:text-6xl font-bold text-[var(--primary)] mb-3">
      Our Signature Dishes
    </h1>
    <p class="text-gray-200 text-lg max-w-2xl mx-auto">
      Handcrafted with the freshest local ingredients and served with passion
    </p>
  </div>
</section>

    <div class="featured-grid">

        <div class="featured-item">
            <div class="featured-img">
                <img src="imgs/crispypata.jpg" alt="crispypata">
            </div>
            <div class="featured-content">
                <h3>Crispy Pata (Jumbo)</h3>
                <p>Malutong sa labas at malambot sa loob, perpektong piniritong pata ng baboy na sinamahan ng maasim-alat na sawsawang toyo at suka. Isang paboritong ulam na siguradong pampagana.</p>
                <div class="price">₱750</div>
            </div>
        </div>

        <div class="featured-item">
            <div class="featured-img">
                <img src="imgs/karekare.jfif" alt="karekare">
            </div>
            <div class="featured-content">
                <h3>Kare Kare</h3>
                <p>Crispy Liempo at mga gulay na niluto sa makremang sarsang mani. Mas sumasarap kapag sinabayan ng bagoong para sa tunay na lutong Pinoy na lasa.</p>
                <div class="price">₱120</div>
            </div>
        </div>

        <div class="featured-item">
            <div class="featured-img">
                <img src="imgs/sisig.jfif" alt="sisig">
            </div>
            <div class="featured-content">
                <h3>Sisig</h3>
                <p>Mainit-init na sizzling plate ng tinadtad na baboy na may sibuyas, sili, at kalamansi. Malutong, malasa, at perfect kainin kasama ng kanin o pulutan sa inuman.</p>
                <div class="price">₱100</div>
            </div>
        </div>
    </div>

    <div class="featured-grid">
        <div class="featured-item">
            <div class="featured-img">
                <img src="imgs/petchay.png" alt="chopsuey">
            </div>
            <div class="featured-content">
                <h3>Chopsuey</h3>
                <p>Tikman ang masarap at malinamnam na Chopsuey, puno ng sari-saring gulay at manok na siguradong pampabusog! Tamang-tama para sa masarap at malusog na kain sa bawat okasyon.</p>
                <div class="price">₱80</div>
            </div>
        </div>

        <div class="featured-item">
            <div class="featured-img">
                <img src="imgs/bbq.png" alt="bbq">
            </div>
            <div class="featured-content">
                <h3>Barbecue</h3>
                <p>Juicy at freshly grilled na Barbecue, na may tamang alat at tamis, na inihaw hanggang sa perpektong lutong-balat! Perfect na kasama sa bawat handaan o simpleng salu-salo kasama ang pamilya at kaibigan.</p>
                <div class="price">₱80 (4 pcs)</div>
            </div>
        </div>

        <div class="featured-item">
            <div class="featured-img">
                <img src="imgs/chicken.png" alt="chicken">
            </div>
            <div class="featured-content">
                <h3>Fried Chicken</h3>
                <p>Crispy on the outside, juicy on the inside! ganito ang fried chicken na siguradong babalik-balikan mo! Tikman na ang bawat pirasong ginawang espesyal para sayo!</p>
                <div class="price">₱90 (2 pcs)</div>
            </div>
        </div>
    </div>

    <div class="featured-grid">
        <div class="featured-item">
            <div class="featured-img">
                <img src="imgs/Wings 2.png" alt="wings2">
            </div>
            <div class="featured-content">
                <h3>Garlic Parmesan Wings</h3>
                <p>Garlic Parmesan wings na puno ng buttery parmesan cheese at tamang sipa ng bawang sa bawat kagat. Tikman ang sarap na siguradong hihigop sayo pabalik para sa isa pang serving!</p>
                <div class="price">₱140 (6 pcs)</div>
            </div>
        </div>

        <div class="featured-item">
            <div class="featured-img">
                <img src="imgs/Wings 1.png" alt="wings1">
            </div>
            <div class="featured-content">
                <h3>Sweet Chili Wings</h3>
                <p>Ang aming Sweet Chili Wings ay may tamang timpla ng tamis at anghang na kumakapit sa bawat malutong na kagat. Siguradong mapapa tubig ka sa anghang nitong hindi nakakasawa!</p>
                <div class="price">₱140 (6 pcs)</div>
            </div>
        </div>

        <div class="featured-item">
            <div class="featured-img">
                <img src="imgs/pata.png" alt="pata">
            </div>
            <div class="featured-content">
                <h3>Crispy Pata (Large)</h3>
                <p>Malutong sa labas at malambot sa loob, perpektong piniritong pata ng baboy na sinamahan ng maasim-alat na sawsawang toyo at suka. Isang paboritong ulam na siguradong pampagana.</p>
                <div class="price">₱400</div>
            </div>
        </div>
    </div>

</section>
';
// Footer
echo '
<footer id="contact">
    <div class="footer-grid">
        <div class="footer-col">
            <h3>About Kendo\'s</h3>
            <p>Ang Kendos ay isang lugar kung saan ang pagkain ay laging masaya at sulit. Sa linyang “Ang Saya Kumain, Laging Unli!”, hatid namin ang walang katapusang sarap at saya sa bawat kainan kasama ang pamilya at mga kaibigan.</p>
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
            <p><i class="fas fa-map-marker-alt"></i> ' . $address . '</p>
            <p><i class="fas fa-phone"></i> ' . $phone_display . '</p>
            <p><i class="fas fa-envelope"></i> ' . $email . '</p>
            <p><i class="fas fa-clock"></i> ' . $open_hours . '</p>
        </div>
    </div>

    <div class="copyright">
        &copy; ' . $year . ' ' . $site_name . '. All Rights Reserved.
    </div>
</footer>
';

?>

<script>
    // Mobile Menu Toggle
    function toggleMenu() {
        document.querySelector('.nav-links').classList.toggle('active');
        document.querySelector('.hamburger').classList.toggle('active');
    }

    // Header Scroll Effect
    window.addEventListener('scroll', function() {
        const header = document.getElementById('header');
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();

            if (document.querySelector(".nav-links").classList.contains("active")) {
                toggleMenu();
            }

            document.querySelector(this.getAttribute("href")).scrollIntoView({
                behavior: "smooth"
            });
        });
    });

    let index = 0;
    const testimonials = document.querySelectorAll(".testimonial-item");

    function showTestimonial() {
        testimonials.forEach((item, i) => {
            item.classList.remove("active");
            if (i === index) item.classList.add("active");
            });
        index = (index + 1) % testimonials.length;
}

showTestimonial(); // show first
setInterval(showTestimonial, 4000); // switch every 4 seconds
</script>

</body>
</html>
