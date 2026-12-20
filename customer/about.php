<?php
$teamMembers = [
    [
        "name" => "TAN JIA YEE",
        "role" => "Web Developer",
        "description" => "Responsible for developing and designing the website.",
        "image" => "team-member-1.png"
    ],
    [
        "name" => "FIONA LEW ROU YI",
        "role" => "System Developer",
        "description" => "Responsible for system functionality and database development.",
        "image" => "team-member-2.jpg"
    ],
    [
        "name" => "THAM CHI XUAN",
        "role" => "UI/UX Designer",
        "description" => "Responsible for website layout and user experience.",
        "image" => "team-member-3.jpg"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | LEGEND GAMING</title>

    <link rel="stylesheet" href="css/style.css?v=3">
    <link rel="stylesheet" href="css/about.css">
</head>

<body>

<?php require __DIR__ . '/includes/header.php'; ?>
   
<!-- ABOUT HERO -->
<section class="about-hero">

    <div class="about-hero-content">
        <p class="about-label">GET TO KNOW US</p>

        <h1>
            ABOUT <span>LEGEND</span>
        </h1>

        <p>
            Technology meets simplicity.
            Discover who we are and what drives our passion
            for gaming technology.
        </p>
    </div>

</section>


<!-- BRAND INTRODUCTION -->
<section class="about-introduction">

    <div class="about-intro-content">

        <p class="section-label">WHO WE ARE</p>

        <h2>
            MORE THAN JUST <span>GAMING GEAR.</span>
        </h2>

        <p>
            LEGEND GAMING is an online gaming accessories store
            dedicated to providing quality gaming products for
            gamers and technology enthusiasts.
        </p>

        <p>
            We aim to make gaming technology more accessible
            through a convenient and user-friendly shopping
            experience. From gaming mice and keyboards to
            headsets and other accessories, we bring essential
            gaming equipment together in one place.
        </p>

    </div>

    <div class="about-intro-highlight">

        <div class="highlight-symbol">L</div>

        <h3>LEGEND GAMING</h3>

        <p>Technology meets simplicity.</p>

    </div>

</section>


<!-- MISSION -->
<section class="about-mission">

    <div class="mission-card">
        <div class="mission-icon">01</div>

        <h3>OUR MISSION</h3>

        <p>
            To provide quality gaming accessories through
            a convenient, reliable and user-friendly online
            shopping experience.
        </p>
    </div>

    <div class="mission-card">
        <div class="mission-icon">02</div>

        <h3>OUR VISION</h3>

        <p>
            To become a trusted online destination for gamers
            seeking quality gaming technology and accessories.
        </p>
    </div>

</section>


<!-- TEAM MEMBERS -->
<section class="team-section">

    <div class="team-heading">
        <p class="section-label">THE PEOPLE BEHIND THE PROJECT</p>

        <h2>
            MEET OUR <span>TEAM</span>
        </h2>

        <p>
            A team working together to create a better
            online gaming shopping experience.
        </p>
    </div>


    <div class="team-grid">

        <?php foreach ($teamMembers as $member): ?>

            <div class="team-card">

                <div class="team-image">
                    <img
                        src="images/<?php echo htmlspecialchars($member['image']); ?>"
                        alt="<?php echo htmlspecialchars($member['name']); ?>"
                    >
                </div>

                <div class="team-info">

                    <h3>
                        <?php echo htmlspecialchars($member['name']); ?>
                    </h3>

                    <p class="team-role">
                        <?php echo htmlspecialchars($member['role']); ?>
                    </p>

                    <p class="team-description">
                        <?php echo htmlspecialchars($member['description']); ?>
                    </p>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>


<!-- FOOTER -->
<footer class="footer">

    <div class="footer-content">

        <div class="footer-brand">
            <h2>LEGEND GAMING</h2>

            <p>
                Technology meets simplicity.
                Level up your gaming experience.
            </p>
        </div>

        <div class="footer-links">
            <h3>QUICK LINKS</h3>

            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="customer/products.php">Products</a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>
            &copy; <?php echo date("Y"); ?> LEGEND GAMING.
            All Rights Reserved.
        </p>
    </div>

</footer>


<script src="js/main.js?v=3"></script>

</body>
</html>
