<?php
$server = 'https://indabaxug.com';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary-gradient fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="./">
            <img src="<?= $server ?>/assets/images/logo.jpeg" alt="Indaba&Xopf;Ug Logo" height="40" class="d-inline-block align-top">
            &nbsp;
            Indaba&Xopf; U&gopf;anda 
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="<?= $server ?>"><i class="bi bi-house-fill me-1"></i>Home</a></li>
                <li class="nav-item"><a target="_blank" class="nav-link" href="<?= $server ?>/indabax2025/"><i class="bi bi-house-fill me-1"></i>Conference</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $server ?>"><i class="bi bi-house-fill me-1"></i>Collaborations</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $server ?>/careers"><i class="bi bi-house-fill me-1"></i>Careers</a></li>
                <!-- <li class="nav-item"><a class="nav-link" href="#conference"><i class="bi bi-calendar3-event me-1"></i>Conference</a></li> -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="pastEventsDropdown" role="button">
                        <i class="bi bi-calendar3-event me-1"></i>Past Events <i class="bi bi-chevron-down ms-1"></i>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="pastEventsDropdown">
                        <li><a target="_blank" class="dropdown-item" href="https://indabaxug.github.io/">Indaba&Xopf; 2024</a></li>
                        <li><a target="_blank" class="dropdown-item" href="https://indabaxug.github.io/index2023.html">Indaba&Xopf; 2023</a></li>
                        <li><a target="_blank" class="dropdown-item" href="https://indabaxug.github.io/index2022.html">Indaba&Xopf; 2022</a></li>
                        <li><a target="_blank" class="dropdown-item" href="https://indabaxug.github.io/index21.html">Indaba&Xopf; 2021</a></li>
                        <li><a target="_blank" class="dropdown-item" href="https://indabaxug.github.io/index2019.html">Indaba&Xopf; 2021</a></li>
                    </ul>
                </li>                
                <li class="nav-item"><a class="nav-link" href="<?= $server ?>/#ai-clubs"><i class="bi bi-people-fill me-1"></i>University AI Clubs</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $server ?>/ai-lab/"><i class="bi bi-laptop me-1"></i>AI Research Lab</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="pastEventsDropdown" role="button">
                        <i class="bi bi-calendar3-event me-1"></i>About <i class="bi bi-chevron-down ms-1"></i>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="pastEventsDropdown">
                        <li><a class="dropdown-item" href="<?= $server ?>/about/our-mission">Our Mission</a></li>
                        <li><a class="dropdown-item" href="<?= $server ?>/about/who-we-are">Who We Are</a></li>
                        <li><a class="dropdown-item" href="<?= $server ?>/about/support">Support Us</a></li>
                    </ul>
                </li> 
                <li class="nav-item"><a href="<?= $server ?>/#contact" class="btn btn-outline-light"><i class="bi bi-envelope-fill me-1"></i>Contact Us</a></li>
                
                <!-- <li class="nav-item"><a href="#register" class="btn btn-primary-indabax"><i class="bi bi-person-plus-fill me-1"></i>Register</a></li> -->
            </ul>
        </div>
    </div>
</nav>