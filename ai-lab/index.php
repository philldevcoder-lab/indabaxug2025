<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>AI Research Lab - Indaba𝕏 Uganda - Igniting AI Innovation</title>
        <meta name="description" content="Explore the cutting-edge AI Research Lab at Deep Learning Indaba𝕏 Uganda. Discover our research focus areas, partnerships, publications, and impact in advancing AI in Uganda and beyond.">

        <!-- Responsive Meta Tag -->
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- SEO Meta Tags -->
        <meta name="keywords" content="AI Research Lab, Deep Learning, Machine Learning, Natural Language Processing, Computer Vision, AI Ethics, Human-Centered AI, Uganda AI Research">
        <meta name="author" content="Deep Learning Indaba Uganda AI Lab">
        <meta name="robots" content="index, follow">

        <!-- Open Graph Meta Tags (for social media) -->
        <meta property="og:title" content="AI Research Lab - Indaba X Uganda - Igniting AI Innovation">
        <meta property="og:description" content="Explore the cutting-edge AI Research Lab at Deep Learning Indaba X Uganda. Discover our research, partnerships, and impact.">
        <meta property="og:image" content="../assets/images/ai-lab-og.jpg"> <!-- Replace with actual image URL -->
        <meta property="og:url" content="https://indabaxug.com/ai-lab"> <!-- Update with actual page URL -->
        <meta property="og:type" content="website">

        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="AI Research Lab - Indaba X Uganda">
        <meta name="twitter:description" content="Cutting-edge AI Research in Uganda. Explore our focus, collaborations, and impact.">
        <meta name="twitter:image" content="../assets/images/ai-lab-twitter.jpg"> <!-- Replace with actual image URL -->
        <meta name="twitter:site" content="@indabaxug">

        <!-- Favicon -->
        <link rel="icon" href="../assets/images/logo.jpeg" type="image/jpeg">

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <!-- Custom Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet"> <!-- Open Sans added -->

        <!-- Custom Stylesheet -->
        <link rel="stylesheet" href="../assets/css/styles.css">
        <style>
            /* Hero Section Specific for AI Lab Page */
            .hero-slider-ai-lab {
                background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('../assets/images/ai-lab-header.jpg'); /* Replace with your AI Lab header image */
                background-size: cover;
                background-position: center;
                color: white;
                padding: 150px 0; /* Adjust padding as needed */
                text-align: center;
            }

            .hero-slider-ai-lab h1 {
                font-size: 3.5rem;
                font-weight: bold;
                margin-bottom: 1rem;
            }

            .hero-slider-ai-lab p {
                font-size: 1.2rem;
                max-width: 700px;
                margin: 0 auto;
                line-height: 1.6;
            }

             /* Feature Card Styling for Research Areas */
            .research-feature-card {
                border: none;
                border-radius: 10px;
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
                overflow: hidden;
            }

            .research-feature-card-img {
                height: 200px; /* Adjust as needed */
                object-fit: cover;
            }

            .research-feature-card-body {
                padding: 1.5rem;
            }

            .research-feature-card-title {
                font-weight: bold;
                margin-bottom: 1rem;
                color: var(--brunswick-green);
            }

            .research-feature-card-text {
                color: var(--gray-700);
                line-height: 1.6;
            }

            /* Section Titles */
            .section-title {
                font-size: 2.5rem;
                font-weight: bold;
                color: var(--brunswick-green);
                margin-bottom: 2rem;
                text-align: center;
            }

            .section-lead {
                font-size: 1.2rem;
                color: var(--gray-700);
                text-align: center;
                margin-bottom: 3rem;
            }

            /* Partner Logos Section */
            .partner-logo {
                max-height: 80px; /* Adjust as needed */
                margin: 1rem;
                opacity: 0.8;
                transition: opacity 0.3s ease-in-out;
            }

            .partner-logo:hover {
                opacity: 1;
            }

            /* Publications Section */
            .publication-item {
                margin-bottom: 1.5rem;
                padding-bottom: 1.5rem;
                border-bottom: 1px solid #eee;
            }

            .publication-item:last-child {
                border-bottom: none;
            }

            .publication-title {
                font-weight: bold;
                color: var(--brunswick-green);
            }

            .publication-authors {
                font-style: italic;
                color: var(--gray-600);
            }

            .publication-journal {
                color: var(--gray-700);
            }
            .publication-link{
                color: var(--caribbean-current) !important;
            }

            #ai-lab{
                position: relative;
                top: -200px;
                z-index: 10 !important;
                background: #fff;
                left: 50%;
                transform: translateX(-50%);
            }
            @media (max-width: 802px) {
                #ai-lab{
                    top: -100px;
                    /* border: 1px solid red; */
                }
            }
                /* Mission Section Styles */
            #ai-lab .text-caribbean-current {
                color: var(--caribbean-current); /* Utility class for caribbean current color */
            }

            #ai-lab h1 {
                color: var(--brunswick-green); /* Ensure main heading color */
                font-family: serif;
                /* font-size: 50px; */
            }
            #ai-lab h2, #ai-lab i{
                color: rgb(138, 137, 137) !important;
                font-family: serif;
            }


            #ai-lab h3 {
                color: var(--brunswick-green); /* Sub-heading color */
                margin-bottom: 1.2rem; /* Spacing below sub-headings */
            }

            #ai-lab p {
                line-height: 1.7; /* Improved readability for paragraphs */
                color: var(--black); /* Ensure paragraph text is black */
            }

            #ai-lab ul, #ai-lab ol {
                /* padding-left: 1.5rem; Indentation for lists */
                margin-bottom: 1rem;
            }

            #ai-lab li {
                margin-bottom: 0.6rem; /* Spacing between list items */
                color: var(--black); /* List item text color */
                display: flex; /* For aligning icons and text in list items */
                align-items: baseline; /* Align icons with text baseline */
            }

            #ai-lab li i {
                margin-right: 0.5rem; /* Spacing between icon and list text */
                font-size: 1em; /* Icon size - adjust if needed */
            }

            #ai-lab .fst-italic {
                color: var(--caribbean-current); /* Color for "Indaba Spirit" italic text */
            }


        </style>
    </head>

<body>

<?php include_once('../inc/header.php'); ?>

<!-- <header class="hero-slider-ai-lab">
    <div class="container">
        <h1>Indaba𝕏 Uganda AI Research Lab</h1>
        <p>Driving AI Advancements and Innovation in Uganda and Beyond</p>
    </div>
</header> -->

<header class="hero-slider hero-slider-unique">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="../assets/images/day1-attendance-header.jpg" class="d-block w-100" alt="Indaba&Xopf; U&gopf;anda Conference">
            </div>
        </div>
    </div>
</header>

<main class=" py-5  col-10" id="ai-lab">
    <div  class="container justify-content-center">
        <div class="row justify-content-center">
            <section class="bg-indabax-light" id="research-focus">
                <div class="container text-center">
                    <h1 class="fw-bold">Indaba𝕏 Uganda AI Research Lab</h1>
                    <p class="lead">Driving AI Advancements and Innovation in Uganda and Beyond. Explore the AI Lab's core research domains, tackling critical challenges in healthcare, agriculture, and education using Deep Learning.</p>
                    <hr class="w-100">
                    <h2 class="section-title">Our Research Focus</h2>
                    <p class="section-lead">Dedicated to advancing the frontiers of Artificial Intelligence, our lab focuses on both core AI domains and human-centered applications to create impactful solutions for Uganda and the wider African continent.</p>
        
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                        <div class="col">
                            <div class="card research-feature-card h-100">
                                <img src="../assets/images/research-showcase2.jpg" class="card-img-top research-feature-card-img" alt="Machine Learning">
                                <div class="card-body research-feature-card-body">
                                    <h5 class="research-feature-card-title">Machine Learning</h5>
                                    <p class="research-feature-card-text">Developing and applying advanced ML algorithms to tackle complex problems in Computer Vision, Natural Language Processing, and Robotics. We aim to push the boundaries of what's possible with ML.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card research-feature-card h-100">
                                <img src="../assets/images/research-showcase.jpg " class="card-img-top research-feature-card-img" alt="Deep Learning">
                                <div class="card-body research-feature-card-body">
                                    <h5 class="research-feature-card-title">Deep Learning</h5>
                                    <p class="research-feature-card-text">Exploring and innovating in Deep Learning techniques, including CNNs, RNNs, and GANs. Our research seeks to unlock new potentials in DL for various applications.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card research-feature-card h-100">
                                <img src="../assets/images/handson-workshop.jpg" class="card-img-top research-feature-card-img" alt="Natural Language Processing">
                                <div class="card-body research-feature-card-body">
                                    <h5 class="research-feature-card-title">Natural Language Processing</h5>
                                    <p class="research-feature-card-text">Investigating NLP methodologies for text analysis, language understanding, and generation. We focus on making AI communicate and understand human language more effectively.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card research-feature-card h-100">
                                <img src="../assets/images/reginaesther-kabale.jpg" class="card-img-top research-feature-card-img" alt="Computer Vision">
                                <div class="card-body research-feature-card-body">
                                    <h5 class="research-feature-card-title">Computer Vision</h5>
                                    <p class="research-feature-card-text">Advancing algorithms and models for image and video analysis, object detection, and scene understanding. Our goal is to enable machines to ‘see’ and interpret visual information like humans.</p>
                                </div>
                            </div>
                        </div>
                    </div>
        
                    <div class="mt-5">
                        <h2 class="section-title" style=" margin-bottom: 1.5rem;">Human-Centered AI</h2>
                        <p class="section-lead text-center" style="font-size: 1.1rem; margin-bottom: 2rem;">We believe AI should serve humanity. Our human-centered AI research ensures ethical, transparent, and collaborative AI systems.</p>
                        <hr class="w-100">
        
                        <div class="row row-cols-1 row-cols-md-3 g-4">
                            <div class="col">
                                <div class="card research-feature-card h-100">
                                    <div class="card-body research-feature-card-body">
                                        <h5 class="research-feature-card-title">Human-Computer Interaction (HCI)</h5>
                                        <p class="research-feature-card-text">Designing intuitive and user-friendly interfaces for AI-powered systems. We strive to make AI accessible and easy to use for everyone.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card research-feature-card h-100">
                                    <div class="card-body research-feature-card-body">
                                        <h5 class="research-feature-card-title">AI Ethics</h5>
                                        <p class="research-feature-card-text">Investigating the ethical implications of AI development and deployment. We are committed to ensuring AI systems align with human values and societal well-being.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card research-feature-card h-100">
                                    <div class="card-body research-feature-card-body">
                                        <h5 class="research-feature-card-title">AI Transparency</h5>
                                        <p class="research-feature-card-text">Developing techniques to provide insights into AI decision-making processes. We promote transparency and accountability in AI systems to build trust.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card research-feature-card h-100">
                                    <div class="card-body research-feature-card-body">
                                        <h5 class="research-feature-card-title">Human-AI Collaboration</h5>
                                        <p class="research-feature-card-text">Exploring ways to design AI systems that collaborate effectively with humans, enhancing productivity and decision-making in various fields.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        
            <section class="py-5 bg-white" id="partnerships">
                <div class="container">
                    <h2 class="section-title">Partnerships and Collaborations</h2>
                    <p class="section-lead">We actively collaborate with leading academic institutions, industry partners, and organizations to amplify our research impact and foster innovation.</p>
                    <hr class="w-100">
        
                    <div class="text-center">
                        <!-- Add Partner Logos Here -->
                        <img src="../assets/images/makerere-ai-lab.jpg" alt="Partner Logo 2" class="partner-logo">
                        <img src="../assets/images/logo.jpeg" alt="Partner Logo 1" class="partner-logo">
                        <img src="../assets/images/sunbird-ai-logo.png" alt="Partner Logo 3" class="partner-logo">
                        <!-- Add more partner logos as needed -->
                    </div>
        
                    <div class="mt-5 text-center">
                        <h3>Interested in Partnering with Us?</h3>
                        <p>We are always looking for new opportunities to collaborate. If you are interested in partnering with the IndabaX Uganda AI Research Lab, please <a href="../#contact">contact us</a>.</p>
                        <a href="../#contact" class="btn btn-primary-indabax btn-lg">Explore Partnership Opportunities <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </section>
        
            <section class="py-5 bg-indabax-light" id="publications">
                <div class="container">
                    <h2 class="section-title">Publications and Impact</h2>
                    <p class="section-lead">Showcasing our commitment to advancing AI knowledge, our researchers actively publish in top-tier conferences and journals. Explore a selection of our recent publications.</p>
        
                    <div class="publication-item d-none">
                        <h3 class="publication-title">Title of Publication 1</h3>
                        <p class="publication-authors">Author 1, Author 2, Author 3</p>
                        <p class="publication-journal">Journal/Conference Name, Year</p>
                        <a href="#" class="publication-link">View Publication <i class="bi bi-box-arrow-up-right"></i></a> <!-- Add actual link -->
                    </div>
        
                    <div class="publication-item d-none">
                        <h3 class="publication-title">Title of Publication 2</h3>
                        <p class="publication-authors">Author 4, Author 5</p>
                        <p class="publication-journal">Conference Name, Year</p>
                        <a href="#" class="publication-link">View Publication <i class="bi bi-box-arrow-up-right"></i></a> <!-- Add actual link -->
                    </div>
        
                    <!-- Add more publication items as needed -->
        
                    <div class="mt-5 text-center">
                        <p>For a comprehensive list of our publications, please visit our <a href="#">Publications Page</a> (coming soon).</p> <!-- Link to publications page if you have one -->
                    </div>
                </div>
            </section>
        </div>
    </div>
    


</main>

<footer   class="bg-indabax-dark text-white py-5">
    <div class="container footer-h">
        <div class="row">
            <div class="col-md-3">
                <a class="navbar-brands" href="./">
                    <img style="border-radius: 12px;" src="../assets/images/logo.jpeg" alt="Indaba𝕏Ug Logo" height="120" width="120" class="d-inline-block align-top">
                </a>
                <p>Indaba𝕏 Uganda </p>
            </div>
            <div class="col-md-3">
                <h5>Explore</h5>
                <ul class="list-unstyled">
                    <li><a href="../#conference" class="text-decoration-none text-white">Conference</a></li>
                    <li><a href="../ai-clubs/" class="text-decoration-none text-white">AI Clubs</a></li>
                    <li><a href="#" class="text-decoration-none text-white">AI Lab</a></li>
                    <li><a href="../#about" class="text-decoration-none text-white">About Us</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Get Involved</h5>
                <ul class="list-unstyled">
                    <li><a href="../#register" class="text-decoration-none text-white">Register for Conference</a></li>
                    <li><a href="../ai-clubs/#join-club" class="text-decoration-none text-white">Join an AI Club</a></li>
                    <li><a href="../ai-clubs/#start-club" class="text-decoration-none text-white">Start an AI Club</a></li>
                    <li><a href="#" class="text-decoration-none text-white">AI Lab Research</a></li>
                    <li><a href="../#contact" class="text-decoration-none text-white">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Useful Links</h5>
                <ul class="list-unstyled">
                    <li><a href="../our-mission/" class="text-decoration-none text-white">Our Mission</a></li>
                    <li><a href="../support/" class="text-decoration-none text-white">Support Us</a></li>
                    <li><a href="../privacy-policy/" class="text-decoration-none text-white">Privacy Policy</a></li>
                    <li><a href="../terms-of-service/" class="text-decoration-none text-white">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="row mt-4 d-flex border-top pt-4">
            <div class="col-md-6">
                <p>© Deep Learning IndabaX Uganda <span id="year"></span></p>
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