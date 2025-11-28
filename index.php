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

// Hero Section
echo '
<section class="hero" id="home">
    <div class="hero-content">
        <h1>Mainit na Sizzlers, Unli Rice, at Siksik sa Sarap!</h1>
        <p>Damhin ang init, amoy, at sarap ng sizzling dishes na siguradong babalik-balikan. Bukas para sa tanghalian at hapunan!</p>
        <div class="btn-group">
            <a href="#bookings" class="btn">Reserve a Table</a>
            <a href="menu1.php" class="btn btn-outline">View Menu</a>
        </div>
    </div>
</section>
';

// Featured Section
echo '
<section class="featured" id="menu">
    <div class="section-title">
        <h2>Our Signature Dishes</h2>
        <p>Handcrafted with the freshest local ingredients and served with passion</p>
    </div>

    <div class="featured-grid">
        <div class="featured-item">
            <div class="featured-img">
                <img src="imgs/crispypata.jpg" alt="Grilled Salmon">
            </div>
            <div class="featured-content">
                <h3>Crispy Pata</h3>
                <p>Malutong sa labas at malambot sa loob, perpektong piniritong pata ng baboy na sinamahan ng maasim-alat na sawsawang toyo at suka. Isang paboritong ulam na siguradong pampagana.</p>
                <div class="price">₱750</div>
            </div>
        </div>

        <div class="featured-item">
            <div class="featured-img">
                <img src="imgs/karekare.jfif" alt="Seafood Platter">
            </div>
            <div class="featured-content">
                <h3>Kare Kare</h3>
                <p>Crispy Liempo at mga gulay na niluto sa makremang sarsang mani. Mas sumasarap kapag sinabayan ng bagoong para sa tunay na lutong Pinoy na lasa.</p>
                <div class="price">₱120</div>
            </div>
        </div>

        <div class="featured-item">
            <div class="featured-img">
                <img src="imgs/sisig.jfif" alt="Ribeye Steak">
            </div>
            <div class="featured-content">
                <h3>Sisig</h3>
                <p>Mainit-init na sizzling plate ng tinadtad na baboy na may sibuyas, sili, at kalamansi. Malutong, malasa, at perfect kainin kasama ng kanin o pulutan sa inuman.</p>
                <div class="price">₱100</div>
            </div>
        </div>
    </div>
</section>
';

// Testimonials
echo '
<section class="testimonials">
    <div class="section-title">
        <h2>What Our Guests Say</h2>
        <p>Don\'t just take our word for it - hear from our satisfied customers</p>
    </div>

    <div class="testimonial-slider">
        <div class="testimonial-item active">
            <div class="testimonial-content">
                <i class="fas fa-quote-left quote-icon"></i>
                <p>"Busog lusog, dami serving kumpleto pa! Nag-enjoy kami ng asawa ko ❤️"</p>
            </div>
            <div class="author">
                <img src="images/ej.jpg" alt="Ej Costes" class="testimonial-photo">
                <span>- Ej Costes</span>
            </div>
        </div>

        <div class="testimonial-item">
            <div class="testimonial-content">
                <i class="fas fa-quote-left quote-icon"></i>
                <p>"Best bang for your buck, pwedeng araw arawin.
Mid range serving pero marami yung servings.
Would recommend:
- SISIG - masarap! disclaimer, spicy yung timpla nila, pero masarap at maraming laman.
- FRIED CHICKEN - masarap din! May sarili silang timpla, hindi nakakaumay, and pairs well sa gravy nila.
We ordered for delivery, maganda at neat yung packaging.
Try pa namin yung iba sa menu nila!"</p>
            </div>
            <div class="author">
                <img src="images/miguel.jpg" alt="Miguel Oniz Angeles Calo" class="testimonial-photo">
                <span>- Miguel Oniz Angeles Calo</span>
            </div>
        </div>

        <div class="testimonial-item">
            <div class="testimonial-content">
                <i class="fas fa-quote-left quote-icon"></i>
                <p>"I really like their tapasilog and bbq. Sulit sa sarap sulit sa presyo! Definitely will buy again. 🙂"</p>
            </div>
            <div class="author">
                <img src="images/jeanette.jpg" alt="Jeanette Tan" class="testimonial-photo">
                <span>- Jeanette Tan</span>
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
