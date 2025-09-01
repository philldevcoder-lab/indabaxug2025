<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Support Indaba&Xopf; U&gopf;anda - Igniting AI Innovation</title>
        <meta name="description" content="&Dfr;eep Learning Indaba&Xopf; U&gopf;anda: Empowering local communities through AI Clubs, hosting an annual conference, and fostering cutting-edge AI research in our AI Lab. Join U&gopf;anda's AI revolution.">
        
        <!-- Responsive Meta Tag -->
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <!-- SEO Meta Tags -->
        <meta name="keywords" content="Deep Learning Indaba, AI Uganda, Artificial Intelligence, Machine Learning, AI Research, AI Clubs, AI Conference">
        <meta name="author" content="Deep Learning Indaba Uganda">
        <meta name="robots" content="index, follow">
    
        <!-- Open Graph Meta Tags (for social media) -->
        <meta property="og:title" content="Deep Learning Indaba X Uganda - Igniting AI Innovation">
        <meta property="og:description" content="Empowering local communities through AI Clubs, hosting an annual conference, and fostering cutting-edge AI research in our AI Lab. Join Uganda's AI revolution.">
        <meta property="og:image" content="../../assets/images/logo.jpeg"> <!--  actual image URL -->
        <meta property="og:url" content="https://indabaxug.com">
        <meta property="og:type" content="website">
    
        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="../../assets/images/logo.jpeg">
        <meta name="twitter:title" content="Deep Learning Indaba X Uganda - Igniting AI Innovation">
        <meta name="twitter:description" content="Empowering local communities through AI Clubs, hosting an annual conference, and fostering AI research in our AI Lab.">
        <meta name="twitter:image" content="../../assets/images/logo.jpeg">
        <meta name="twitter:site" content="@indabaxug">
    
        <!-- Favicon -->
        <link rel="icon" href="../../assets/images/logo.jpeg" type="image/jpeg">
    
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
        <!-- Custom Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet"> <!-- Open Sans added -->
    
        <!-- Custom Stylesheet -->
        <link rel="stylesheet" href="../../assets/css/styles.css">
        <style>
            #mission{
                position: relative;
                top: -200px;
                z-index: 10 !important;
                background: #fff;
                left: 50%;
                transform: translateX(-50%);
            }
            @media (max-width: 802px) {
                #mission{
                    top: -100px;
                    /* border: 1px solid red; */
                }
            }
                /* Mission Section Styles */
            #mission .text-caribbean-current {
                color: var(--caribbean-current); /* Utility class for caribbean current color */
            }

            #mission h1 {
                color: var(--brunswick-green); /* Ensure main heading color */
                font-family: serif;
                /* font-size: 50px; */
            }
            #mission h2, #mission i{
                color: rgb(138, 137, 137) !important;
                font-family: serif;
            }


            #mission h3 {
                color: var(--brunswick-green); /* Sub-heading color */
                margin-bottom: 1.2rem; /* Spacing below sub-headings */
            }

            #mission p {
                line-height: 1.7; /* Improved readability for paragraphs */
                color: var(--black); /* Ensure paragraph text is black */
            }

            #mission ul, #mission ol {
                /* padding-left: 1.5rem; Indentation for lists */
                margin-bottom: 1rem;
            }

            #mission li {
                margin-bottom: 0.6rem; /* Spacing between list items */
                color: var(--black); /* List item text color */
                display: flex; /* For aligning icons and text in list items */
                align-items: baseline; /* Align icons with text baseline */
            }

            #mission li i {
                margin-right: 0.5rem; /* Spacing between icon and list text */
                font-size: 1em; /* Icon size - adjust if needed */
            }

            #mission .fst-italic {
                color: var(--caribbean-current); /* Color for "Indaba Spirit" italic text */
            }

            /* Table Styles (if not already added) */
            .table-indabax {
                width: 100%;
                margin-bottom: 1rem;
                color: var(--black);
                border-collapse: collapse;
            }

            .table-indabax th,
            .table-indabax td {
                padding: 0.75rem;
                border-top: 1px solid #dee2e6;
                text-align: left;
            }

            .table-indabax thead th {
                vertical-align: bottom;
                border-bottom: 2px solid #dee2e6;
                /* background-color: rgb(107, 107, 107); */
                /* color: var(--white); */
                font-weight: bold;
                font-family: serif;
            }

            .table-indabax tbody + tbody {
                border-top: 2px solid #dee2e6;
            }

            .table-indabax-striped tbody tr:nth-of-type(odd) {
                background-color: rgba(0, 0, 0, 0.05);
            }

            .table-indabax-hover tbody tr:hover {
                background-color: rgba(0, 0, 0, 0.075);
            }

            .table-indabax-bordered {
                border: 1px solid #dee2e6;
            }

            .table-indabax-bordered th,
            .table-indabax-bordered td {
                border: 1px solid #dee2e6;
            }

            .table-indabax-responsive {
                display: block;
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            /* Optional: Adjustments for dark backgrounds if you use tables in dark sections */
            .bg-indabax-dark .table-indabax th,
            .bg-indabax-dark .table-indabax td {
                border-color: rgba(255, 255, 255, 0.3);
                color: var(--white);
            }
            .bg-indabax-dark .table-indabax thead th {
                background-color: var(--brunswick-green);
                color: var(--white);
            }
            .indaba-spirit{
                border: 3px solid black;
                padding: 30px;
                border-radius: 15px;
            }
            footer{
                margin-top: -120px;
            }
        </style>
    </head>
    
<body>

<?php include_once('../../inc/header.php'); ?>

<header class="hero-slider hero-slider-unique">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="../../assets/images/day1-attendance-header.jpg" class="d-block w-100" alt="Indaba&Xopf; U&gopf;anda Conference">
            </div>
        </div>
    </div>
</header>

<div class=" py-5  col-10" id="mission">
    <div  class="container justify-content-center">
        <div class="row justify-content-center">
            
            <div class="row justify-content-center">
                <div class="col-md-11">
                    <div class="text-left mb-4">
                        <h1 class="fw-bold"><i class="bi bi-heart text-danger me-2"></i>Support and Sponsorship</h1>

                        <p class="lead">Join us in empowering the next generation of AI innovators in Uganda.</p>
                    </div>
                    <p>
                        The Indaba’s ongoing work relies on the financial support, donations, and sponsorship of many organizations and individuals.
                        By contributing, you help sustain our AI research, community engagement, and skill-building initiatives across Uganda.
                    </p>
                    <h2 class="text-success">Ways to Support Us</h2>
                    <!-- <ul class="list-group list-group-flusdh"> -->
                        <p class="list-group-item"><strong>Direct Donations:</strong> Your financial contributions, no matter the size, make a significant impact. Donations help us fund our programs, scholarships, events, and operational costs.</p>
                        <p class="list-group-item"><strong>Sponsorships:</strong> Become a sponsor of our annual conference, AI Clubs initiative, or AI Lab projects. Sponsorship provides valuable visibility for your organization while directly supporting our key activities</p>
                        <p class="list-group-item"><strong>In-Kind Support:</strong> Offer resources, expertise, or services that can benefit our programs. This could include providing access to software, cloud computing resources, mentorship, or volunteer support</p>
                        <p class="list-group-item"><strong>Volunteer with Us:</strong> Share your knowledge and skills to mentor the AI community. <a href="#">Learn more</a></p>
                    <!-- </ul> -->
                    <h2 class="text-success mt-4">Get in Touch</h2>
                    <p>
                        To discuss donations, sponsorship, or other ways you can support our mission, please reach out to us at
                        <a href="mailto:sponsorship@indabaxug.com" class="text-decoration-none text-primary">sponsorship@indabaxug.com</a>.
                    </p>
                    <div class="text-left mt-4">
                        <a href="mailto:sponsorship@indabaxug.com" class="btn col-6 btn-warning">Become a Sponsor</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</div>

<footer   class="bg-indabax-dark text-white py-5">
    <div class="container footer-h">
        <div class="row">
            <div class="col-md-3">
                <a class="navbar-brands" href="./">
                    <img style="border-radius: 12px;" src="../../assets/images/logo.jpeg" alt="Indaba&Xopf;Ug Logo" height="120" width="120" class="d-inline-block align-top">
                </a>
                <p>Indaba&Xopf; U&gopf;anda </p>
            </div>
            <div class="col-md-3">
                <h5>Explore</h5>
                <ul class="list-unstyled">
                    <li><a href="#conference" class="text-decoration-none text-white">Conference</a></li>
                    <li><a href="#ai-clubs" class="text-decoration-none text-white">AI Clubs</a></li>
                    <li><a href="#ai-lab" class="text-decoration-none text-white">AI Lab</a></li>
                    <li><a href="#about" class="text-decoration-none text-white">About Us</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Get Involved</h5>
                <ul class="list-unstyled">
                    <li><a href="#register" class="text-decoration-none text-white">Register for Conference</a></li>
                    <li><a href="#join-club" class="text-decoration-none text-white">Join an AI Club</a></li>
                    <li><a href="#start-club" class="text-decoration-none text-white">Start an AI Club</a></li>
                    <li><a href="#research" class="text-decoration-none text-white">AI Lab Research</a></li>
                    <li><a href="#contact" class="text-decoration-none text-white">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Useful Links</h5>
                <ul class="list-unstyled">
                    <li><a href="#about" class="text-decoration-none text-white">About Indaba&Xopf; U&gopf;anda</a></li>
                    <li><a href="#donate" class="text-decoration-none text-white">Donate</a></li>
                    <li><a href="/privacy-policy" class="text-decoration-none text-white">Privacy Policy</a></li>
                    <li><a href="/terms-of-service" class="text-decoration-none text-white">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="row mt-4 d-flex border-top pt-4">
            <div class="col-md-6">
                <p>© Deep Learning Indaba&Xopf; Uganda <span id="year"></span></p>
                <script>
                document.getElementById("year").textContent = new Date().getFullYear();
                </script>

            </div>

            <div class="col-md-6 text-md-end">
                <a href="#" class="text-decoration-none text-white me-2"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-decoration-none text-white me-2"><i class="bi bi-twitter-x"></i></a>
                <a href="#" class="text-decoration-none text-white me-2"><i class="bi bi-linkedin"></i></a>
                <a href="#" class="text-decoration-none text-white"><i class="bi bi-instagram"></i></a>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS and Icons -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    window.addEventListener("scroll", function () {
    let navbar = document.querySelector(".navbar");
    let scrollPosition = window.scrollY; 
    let pageHeight = document.documentElement.scrollHeight - window.innerHeight;
    let isMobile = window.innerWidth <= 768; // Adjust breakpoint as needed

    if (isMobile) {
        navbar.style.background = "black"; // Always black on mobile
        // navbar.style.display = "none";
    } else {
        if (scrollPosition >= pageHeight * 0.05) {
            navbar.style.background = "black";
        } else {
            navbar.style.background = "transparent"; // Remove gradient when scrolled back up
        }
    }
});


</script>
</body>
</html>