<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Wow Residency | Hostel Management System</title>

<style>
:root{
    --blue:#2563eb;
    --blue-dark:#1d4ed8;
    --red:#ef4444;
    --red-dark:#b91c1c;
    --purple:#6d28d9;
    --dark:#0f172a;
    --border:#e5e7eb;
    --green:#25D366;
    --gradient-blue-red: linear-gradient(135deg, #2563eb, #ef4444);
}

*{box-sizing:border-box;}

body{
    margin:0;
    font-family:system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
    background:#f6f7fb;
    color:var(--dark);
}

/* ================= NAVBAR ================= */
.nav{
    background:#2563EB;
    position:sticky;
    top:0;
    z-index:100;
    box-shadow:0 6px 20px rgba(0,0,0,0.15);
}

.nav-inner{
    max-width:1100px;
    margin:auto;
    padding:14px 16px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.brand{
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:900;
    color:#fff;
}

.logo{
    width:40px;
    height:40px;
    border-radius:12px;
    background:#fff;
    display:grid;
    place-items:center;
    overflow:hidden;
}

.logo img{
    width:90%;
    height:90%;
    object-fit:contain;
}

.nav-links{
    display:flex;
    align-items:center;
}

.nav-links a{
    margin-left:18px;
    text-decoration:none;
    color:#FFFFFF;
    font-weight:700;
    position:relative;
}

.nav-links a::after{
    content:"";
    position:absolute;
    bottom:-8px;
    left:0;
    width:0;
    height:3px;
    background:#EAF2FF;
    transition:.3s;
}

.nav-links a:hover::after{
    width:100%;
}

/* Login & Signup buttons */
.nav-btn{
    background:#fff;
    color:var(--blue) !important;
    padding:8px 18px;
    border-radius:12px;
    font-weight:800;
    margin-left:14px;
    transition:.3s;
}

.nav-btn:hover{
    background:var(--blue);
    color:#fff !important;
}

/* ================= HERO SLIDER ================= */
.hero {
    background: 
      linear-gradient(
        rgba(15, 23, 42, 0.6),
        rgba(15, 23, 42, 0.6)
      ),
      url("../images/hero.jpg");
    background-size: cover;
    background-position: center;
    z-index: 0;
    height: 80vh;
    position: relative;
}

.slide{
    position:absolute;
    inset:0;
    opacity:0;
    transition:opacity 1s ease-in-out;
}

.slide.active{
    opacity:1;
}

.slide img{
    width:100%;
    height:100%;
    object-fit:cover;
}


.hero::after{
    content:"";
    position:absolute;
    inset:0;
    background: linear-gradient(...blue, red);
    z-index:1;
}

/* Center text */
.hero-content{
    position:absolute;
    inset:0;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:#FFFFFF;
    z-index:2;
    padding:20px;
    animation:fadeIn 2s ease-out;
    
}

.hero-content h1{
    font-size:48px;
    font-weight:700;
    margin-bottom:12px;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
    color: #FFFFFF;
}

.hero-content p{
    font-size:20px;
    max-width:650px;
    margin-bottom:25px;
    text-shadow: 1px 1px 5px rgba(0,0,0,0.4);
    color:#E5E7EB;
}

.hero-content a{
    background:#2563EB;
    color:#FFFFFF;
    padding:14px 36px;
    border-radius:999px;
    text-decoration:none;
    font-size: 16px;
    font-weight:600;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    transition:all 0.3s ease;
}

.hero-content a:hover{
    transform:scale(1.05);
}

/* Hero fade-in animation */
@keyframes fadeIn{
    0%{opacity:0; transform:translateY(20px);}
    100%{opacity:1; transform:translateY(0);}
}

/* ================= ABOUT US ================= */
.about-section{
    max-width:1200px;
    margin:60px auto;
    background:#fff;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    border-radius:16px;
    overflow:hidden;
    display:flex;
    gap:20px;
    height:500px;
    color: var(--dark);
    
}

.about-section img{
    width:60%;
    object-fit:cover;
    height:100%;
    transition: transform 0.5s;
}

.about-section img:hover{
    transform:scale(1.05);
}

.about-text{
    width:40%;
    padding:50px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.about-text h2{
    color:var(--red);
    margin-bottom:20px;
    font-size:38px;
}

.about-text p{
    font-size:17px;
    line-height:1.8;
}



    /* ================= SERVICES ================= */
.services-section {
    max-width: 1200px;
    margin: 80px auto; 
    text-align: center;
    padding: 0 20px;
    font-size:34px;
    color: var(--blue);
}

.services-section h2 {
    color: var(--dark);
    position: relative;
    font-size: 40px; 
    margin-bottom: 50px;
    font-weight: 800;
    letter-spacing: 1px;
}
.services-section h2::after{
    content:"";
    display:block;
    width:70px;
    height:4px;
    background: var(--red);
    margin:14px auto 0;
    border-radius:4px;
}


/* Grid layout */
.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
}

/* Individual service card */
.service-card {
    background: #fff;
    padding: 40px 25px; 
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

/* Hover effect */
.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 45px rgba(0, 0, 0, 0.15);
}

/* Service icon container */
.service-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--blue), var(--red));
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 36px;
    border-radius: 50%;
    margin-bottom: 25px;
    box-shadow: 0 8px 18px rgba(37,99,235,0.25)
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Hover icon effect */
.service-card:hover .service-icon {
    transform: scale(1.15) rotate(5deg);
    box-shadow: 0 15px 35px rgba(239,68,68,0.45);
}

/* Service title */
.service-card h3 {
    margin-bottom: 15px;
    font-size:34px;
    color: var(--blue);
    font-weight: 700;
    transition: color 0.3s ease;
}


/* Hover title color */
.service-card:hover h3 {
    color: var(--blue);
}

/* Service description */
.service-card p {
    font-size: 16px;
    color: #64748b;
    line-height: 1.8;
    text-align: center;
    max-width: 260px; 
}

/* Optional subtle gradient background for icons */
.service-icon-gradient {
    background: linear-gradient(135deg, var(--blue), var(--red));
}



/* ================= CONTACT ================= */
.contact-section {
    background: #f6f7fb; /* light background for contrast */
    padding: 60px 20px;
}

.contact-container {
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
    max-width: 1200px;
    margin: auto;
}

/* Individual contact cards */
.contact-info, .contact-map {
    flex: 1 1 400px;
    background: #fff; /* white card look */
    padding: 30px 25px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Hover effect on cards */
.contact-info:hover, .contact-map:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 45px rgba(0,0,0,0.15);
}

/* Contact headings */
.contact-info h2 {
    color: var(--blue); /* theme blue */
    font-size: 28px;
    margin-bottom: 20px;
    font-weight: 700;
}

/* Contact info text */
.contact-info p {
    color: var(--dark);
    font-size: 16px;
    line-height: 1.8;
    margin-bottom: 12px;
}

/* Highlight WhatsApp link with theme green */
.contact-info .whatsapp a {
    color: var(--green);
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s ease;
}

.contact-info .whatsapp a:hover {
    color: #1DA851; /* slightly darker green on hover */
}

/* Social icons styling */
.contact-info .social-icons {
    margin-top: 15px;
    display: flex;
    gap: 15px;
}

.contact-info .social-icons a {
    display: inline-block;
    width: 38px;
    height: 38px;
    background: var(--blue);
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    transition: transform 0.3s ease, background 0.3s ease;
    text-decoration: none;
}

.contact-info .social-icons a:hover {
    transform: scale(1.1);
    background: var(--red); /* accent color on hover */
}

/* Google Map card */
.contact-map iframe {
    width: 100%;
    height: 100%;
    min-height: 300px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.contact-map:hover iframe {
    transform: scale(1.02);
    box-shadow: 0 25px 45px rgba(0,0,0,0.15);
}

/* Responsive adjustments */
@media(max-width:768px){
    .contact-container {
        flex-direction: column;
    }
    .contact-info, .contact-map {
        width: 100%;
    }
}

Responsive adjustments
@media(max-width:768px){
    .contact-container {
        flex-direction: column;
    }
    .contact-info, .contact-map {
        width: 100%;
    }
}



Responsive 
@media(max-width:768px){
    .hero-content h1{font-size:34px;}
    .hero{height:65vh;}
    .about-section{
        flex-direction:column;
        height:auto;
    }
    .about-section img,
    .about-text{
        width:100%;
        padding:25px;
    }
}
/* ================= FOOTER ================= */
.footer {
    background: linear-gradient(135deg, var(--blue-dark), var(--blue));
    color: #e5e7eb;
    padding: 60px 20px 30px;
    margin-top: 80px;
}

.footer-container {
    max-width: 1200px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 40px;
}

.footer h3 {
    color: #fff;
    margin-bottom: 18px;
    font-size: 20px;
    font-weight: 800;
}

.footer p,
.footer a {
    color: #e5e7eb;
    font-size: 15px;
    line-height: 1.8;
    text-decoration: none;
}

.footer a:hover {
    color: #fff;
}

.footer-links a {
    display: block;
    margin-bottom: 10px;
    font-weight: 500;
}

.footer-social {
    display: flex;
    gap: 14px;
    margin-top: 10px;
}

.footer-social a {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #fff;
    color: var(--blue);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    transition: transform 0.3s ease, background 0.3s ease;
}

.footer-social a:hover {
    background: var(--red);
    color: #fff;
    transform: scale(1.1);
}

.footer-bottom {
    text-align: center;
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.2);
    font-size: 14px;
    color: #cbd5f5;
}

</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<div class="nav">
    <div class="nav-inner">
        <div class="brand">
            <div class="logo">
                <img src="images/logo.jpg" alt="Wow Residency Logo">
            </div>
            Wow Residency
        </div>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="rooms.php">Rooms</a>
            <a href="notices.php">Testimonials</a>
            <a href="contact.php">Contact</a>
            <a href="auth/login.php" class="nav-btn">Login</a>
            <a href="auth/register.php" class="nav-btn">Sign Up</a>
        </div>
    </div>
</div>

<!-- ================= HERO SLIDER ================= -->
<div class="hero">
    <div class="slide active">
        <img src="images/slide1.jpg" alt="Hostel">
    </div>
    <div class="slide">
        <img src="images/slide2.jpg" alt="Rooms">
    </div>
    <div class="slide">
        <img src="images/slide3.jpg" alt="Facilities">
    </div>

    <div class="hero-content">
        <h1>Welcome to Wow Residency</h1>
        <p>A safe, comfortable and modern hostel designed for students and professionals.</p>
        <a href="auth/register.php">Join Now</a>
    </div>
</div>

<!-- ================= ABOUT US ================= -->
<div class="about-section">
    <img src="images/room.jpg" alt="Room Image">
    <div class="about-text">
        <h2>About Us</h2>
        <p>
            Wow Residency provides a modern and secure environment for students and professionals. 
            Our hostel offers comfortable rooms, high-speed internet, study areas, and recreational spaces 
            to ensure you feel at home. Experience convenience, community, and care under one roof.
        </p>
    </div>
</div>

<!-- ================= SERVICES ================= -->
<div class="services-section">
    <h2>Our Services</h2>
    <div class="services-grid">
        <div class="service-card">
            <div class="service-icon">🏨</div>
            <h3>Comfortable Rooms</h3>
            <p>Well-furnished rooms for students and professionals with all essential amenities.</p>
        </div>
        <div class="service-card">
            <div class="service-icon">📶</div>
            <h3>High-Speed WiFi</h3>
            <p>Reliable and fast internet for study, work, and entertainment purposes.</p>
        </div>
        <div class="service-card">
            <div class="service-icon">🍽️</div>
            <h3>Delicious Meals</h3>
            <p>Healthy and tasty meals served daily to keep you energized and satisfied.</p>
        </div>
        <div class="service-card">
            <div class="service-icon">🎯</div>
            <h3>Study & Recreation</h3>
            <p>Quiet study areas and recreational spaces to relax and socialize.</p>
        </div>
    </div>
</div>

<!-- ================= WHY CHOOSE US (Modern Horizontal Cards) ================= -->
<div class="services-section" style="background:#f6f7fb;">
  <h2>Why Choose Wow Residency?</h2>

  <div class="why-choose-grid">
    <div class="choose-card">
      <div class="choose-icon">🔐</div>
      <h3>Safe & Secure</h3>
      <p>24/7 security, CCTV monitoring, and a disciplined environment for peace of mind.</p>
    </div>
    <div class="choose-card">
      <div class="choose-icon">📍</div>
      <h3>Prime Locations</h3>
      <p>Easy access to colleges, offices, transportation, and essential facilities.</p>
    </div>
    <div class="choose-card">
      <div class="choose-icon">👨‍🎓</div>
      <h3>Student Friendly</h3>
      <p>Quiet study environment with rules designed for academic success.</p>
    </div>
    <div class="choose-card">
      <div class="choose-icon">💬</div>
      <h3>Responsive Management</h3>
      <p>Quick support for maintenance, inquiries, and resident concerns.</p>
    </div>
  </div>
</div>

<style>
/* ================= WHY CHOOSE US ================= */
.why-choose-grid {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    max-width: 1100px;
    margin: auto;
    gap: 25px;
}

.choose-card {
    flex: 1 1 220px;
    background: #fff;
    padding: 30px 20px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.choose-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 45px rgba(0,0,0,0.12);
}

.choose-icon {
    font-size: 40px;
    margin-bottom: 15px;
    color: var(--red); /* red accent like your landing page highlights */
}

.choose-card h3 {
    font-size: 20px;
    color: var(--dark);
    margin-bottom: 12px;
    font-weight: 700;
}

.choose-card p {
    font-size: 15px;
    color: #555;
    line-height: 1.6;
}
</style>


<!-- ================= QUICK STATS ================= -->
<div class="services-section">
    <h2>Our Hostel at a Glance</h2>

    <div class="services-grid">
        <div class="service-card">
            <h3>500+</h3>
            <p>Happy Residents</p>
        </div>

        <div class="service-card">
            <h3>5+</h3>
            <p>Prime Locations</p>
        </div>

        <div class="service-card">
            <h3>24/7</h3>
            <p>Security & Support</p>
        </div>

        <div class="service-card">
            <h3>95%</h3>
            <p>Resident Satisfaction</p>
        </div>
    </div>
</div>

<!-- ================= FAQ ================= -->
<div class="faq-section">
  <h2>Frequently Asked Questions</h2>

  <div class="faq-container">
    <div class="faq-item">
      <button class="faq-question">Who can stay at Wow Residency? <span>+</span></button>
      <div class="faq-answer">
        <p>Students and working professionals looking for a safe and comfortable stay.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">Are meals included? <span>+</span></button>
      <div class="faq-answer">
        <p>Yes, hygienic and nutritious meals are provided daily.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">Is WiFi available? <span>+</span></button>
      <div class="faq-answer">
        <p>High-speed internet is available in all rooms and common areas.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">How can I apply? <span>+</span></button>
      <div class="faq-answer">
        <p>You can apply online after login or visit us directly for inquiries.</p>
      </div>
    </div>
  </div>
</div>

<style>
/* ================= FAQ SECTION ================= */
.faq-section {
    max-width: 1000px;
    margin: 80px auto;
    padding: 0 20px;
}

.faq-section h2 {
    text-align: center;
    color: var(--dark);
    position: relative;
    font-size: 40px;
    margin-bottom: 40px;
    font-weight: 800;
}
.faq-section h2::after{
    content:"";
    display:block;
    width:70px;
    height:4px;
    background: var(--red);
    margin:14px auto 0;
    border-radius:4px;
}

.faq-container {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.faq-item {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.faq-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.12);
}

.faq-question {
    width: 100%;
    background: var(--blue);
    color: #fff;
    border: none;
    padding: 18px 25px;
    font-size: 18px;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-radius: 15px;
    transition: background 0.3s ease;
}

.faq-question:hover {
    background: var(--blue-dark);
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease, padding 0.3s ease;
    background: #f6f7fb;
    padding: 0 25px;
}

.faq-answer p {
    margin: 15px 0;
    font-size: 16px;
    color: var(--dark);
}

/* Active FAQ */
.faq-item.active .faq-answer {
    max-height: 200px; /* adjust based on content */
    padding: 15px 25px;
}

.faq-item.active .faq-question span {
    transform: rotate(45deg);
    transition: transform 0.3s ease;
}

.faq-question span {
    font-size: 24px;
    transition: transform 0.3s ease;
}
</style>

<script>
// FAQ accordion functionality
const faqs = document.querySelectorAll('.faq-item');

faqs.forEach(faq => {
  faq.querySelector('.faq-question').addEventListener('click', () => {
    faq.classList.toggle('active');
  });
});
</script>




<!-- ================= CONTACT INFO WITH MAP ================= -->
<div class="contact-section" id="contact">
  <div class="contact-container">
    <!-- Contact Info -->
    <div class="contact-info">
      <h2>Contact Info</h2>
      <p><strong>Address:</strong> Baneshwor, Thapatali, Sadobato.</p>
      <p><strong>Email:</strong> <a href="mailto:info@wowhostel.com">info@wowhostel.com</a></p>
      <p><strong>Hostel Call:</strong> +977 9844567168</p>
      <p class="whatsapp"><strong>WhatsApp:</strong> 
        <a href="https://wa.me/9841678913" target="_blank">9841678913</a>
      </p>

      <h3>Follow Us</h3>
      <div class="social-icons">
          <a href="#" target="_blank">F</a>
          <a href="#" target="_blank">I</a>
      </div>
    </div>

    <!-- Google Map -->
    <div class="contact-map">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3533.2275914574116!2d85.34395307492204!3d27.67935982672635!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb190053935d6d%3A0xafdde2f3fcda2883!2sWow%20Residency-%20Koteswor%20Branch!5e0!3m2!1sen!2snp!4v1767199676543!5m2!1sen!2snp" 
        width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
  </div>
</div>


<!-- ================= SLIDER SCRIPT ================= -->
<script>
let slides = document.querySelectorAll(".slide");
let index = 0;

setInterval(() => {
    slides[index].classList.remove("active");
    index = (index + 1) % slides.length;
    slides[index].classList.add("active");
}, 4000);
</script>
<!-- ================= FOOTER ================= -->
<footer class="footer">
    <div class="footer-container">

        <!-- Brand -->
        <div>
            <h3>Wow Residency</h3>
            <p>
                A safe, modern, and comfortable hostel for students and professionals.
                Designed for convenience, community, and peace of mind.
            </p>
        </div>

        <!-- Quick Links -->
        <div class="footer-links">
            <h3>Quick Links</h3>
            <a href="index.php">Home</a>
            <a href="rooms.php">Rooms</a>
            <a href="notices.php">Testimonials</a>
            <a href="contact.php">Contact</a>
        </div>

        <!-- Contact -->
        <div>
            <h3>Contact</h3>
            <p>📍 Baneshwor, Thapatali, Sadobato</p>
            <p>📞 +977 9844567168</p>
            <p>✉ info@wowhostel.com</p>
        </div>

        <!-- Social -->
        <div>
            <h3>Follow Us</h3>
            <div class="footer-social">
                <a href="#">F</a>
                <a href="#">I</a>
                <a href="#">W</a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        © <?php echo date("Y"); ?> Wow Residency. All rights reserved.
    </div>
</footer>


</body>
</html>




