<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Index Page">
    <meta name="keywords" content="index, home">
    <meta name="author" content="Siew Yat Fei">
    <title>HyperTech - Home</title>
    <link href="styles/style.css" rel="stylesheet">
    <link rel="icon" href="images/company-logo.png" type="image/x-icon">
    <script src="scripts/enhancements.js"></script>
</head>
<body>
    <?php include 'nav_menu.inc'; ?> <!-- Navigation Menu -->
    <main id="main">
        <?php include 'banner.inc'; ?> <!-- Banner on Bottom Right -->
        <section class="home-first fade-in-move-section">
            <img src="images/tech-lineup-blurry.png" alt="Tech Lineup" class="tech-lineup">
            <section class="text-overlay">
                <h2>We Make Your Websites</h2>
            </section>
            <a href="#about-company">
                <section class="link-overlay">
                    <p>Learn More</p>
                </section>
            </a>
        </section>
        <section class="white-background" id="about-company">
            <section>
                <h2>ABOUT THE COMPANY</h2>
                <p>Key features of our company</p>
            </section>
            <section class="about-icons">
                <section>
                    <img src="images/monitor-icon.png" alt="Monitor Icon">
                    <h3>Responsive</h3>
                    <p>Our website and services adapt seamlessly to meet your needs, no matter where you are or what device you're using.</p>
                </section>
                <section>
                    <img src="images/heart-icon.png" alt="Heart Icon">
                    <h3>Passion</h3>
                    <p>We approach every project with enthusiasm and a genuine love for what we do, ensuring exceptional results.</p>
                </section>
                <section>
                    <img src="images/diamond-icon.png" alt="Diamond Icon">
                    <h3>Design</h3>
                    <p>We approach every project with enthusiasm and a genuine love for what we do, ensuring exceptional results.</p>
                </section>
                <section>
                    <img src="images/gear-icon.png" alt="Gear Icon">
                    <h3>Support</h3>
                    <p>We provide unwavering support and assistance to our clients, guiding them every step of the way to success.</p>
                </section>   
            </section>
        </section>  
        <section class="join-our-team">
            <img src="images/bearded-man-web.jpg" alt="Bearded Man Web" class="bearded-man-web">
            <section class="text-overlay-join">
                <h2>JOIN THE TEAM</h2>
            </section>
            <a href="jobs.php">
                <section class="link-overlay-join">
                    <p>Jobs Available</p>
                </section>
            </a>
        </section>  
    </main>
    <?php include 'footer.inc'; ?> <!-- Footer -->
</body>
</html>