<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OPTIFIX</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Sticky Header */
        header {
            position: sticky;
            top: 0;
            width: 100%;
            background: #1e293b;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            z-index: 1000;
        }

        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: bold;
            color: #fff;
        }

        .logo img {
            width: 35px;
        }

        /* Navigation */
        nav a {
            margin-left: 20px;
            color: #fff;
            text-decoration: none;
            font-size: 15px;
            transition: color 0.3s;
        }

        nav a:hover {
            color: #38bdf8;
        }

        /* Hero Section */
        section {
            padding: 100px 40px;
        }

        #home {
            background: linear-gradient(135deg, #0f172a, #1e40af);
            color: #fff;
            text-align: center;
        }

        #home h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }

        #home p {
            font-size: 18px;
            max-width: 600px;
            margin: auto;
        }

        /* Services Section */
        #services {
            background: #f1f5f9;
            text-align: center;
        }

        #services h2 {
            font-size: 36px;
            margin-bottom: 30px;
            color: #1e293b;
        }

        .service-cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .service-card {
            background: #fff;
            padding: 20px;
            width: 250px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-card h3 {
            margin-bottom: 15px;
            color: #1e293b;
        }

        .service-card p {
            font-size: 14px;
            color: #334155;
        }

        /* About Section */
        #about {
            background: #e2e8f0;
            text-align: center;
        }

        #about h2 {
            font-size: 36px;
            margin-bottom: 20px;
            color: #1e293b;
        }

        #about p {
            max-width: 700px;
            margin: auto;
            font-size: 16px;
            color: #334155;
        }

        /* Button style */
        .btn {
            display: inline-block;
            padding: 12px 25px;
            margin-top: 20px;
            background: #38bdf8;
            color: #000;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #0ea5e9;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            background: #1e293b;
            color: #fff;
        }
    </style>
</head>
<body>

<!-- Header -->
<header>
    <div class="logo">
        <img src="../OPTIFIX/image/unnamed.jpg" alt="Logo">
        OPTIFIX
    </div>
    <nav>
        <a href="#home">Home</a>
        <a href="#services">Services</a>
        <a href="#about">About</a>
        <a href="../OPTIFIX/view/login.php">Login</a>
        <a href="../OPTIFIX/view/signup.php">Registration</a>
    </nav>
</header>

<!-- Home Section -->
<section id="home">
    <h1>Welcome to OPTIFIX</h1>
    <p>Professional IT services including computer repair, software installation, network support, printer support, virus removal, and OS support.</p>
    <a href="../OPTIFIX/view/requestsevice.php" class="btn">Request Service</a>
</section>

<!-- Services Section -->
<section id="services">
    <h2>Our Services</h2>
    <div class="service-cards">
        <div class="service-card">
            <h3>Computer Repair</h3>
            <p>Quick diagnostics and repair for hardware issues.</p>
        </div>
        <div class="service-card">
            <h3>Software Installation</h3>
            <p>Install and configure software safely and efficiently.</p>
        </div>
        <div class="service-card">
            <h3>Network Support</h3>
            <p>Setup, troubleshoot, and maintain wired and wireless networks.</p>
        </div>
        <div class="service-card">
            <h3>Printer Support</h3>
            <p>Resolve printer issues, setup, and maintain devices.</p>
        </div>
        <div class="service-card">
            <h3>Virus Removal</h3>
            <p>Remove viruses, malware, and optimize your system security.</p>
        </div>
        <div class="service-card">
            <h3>OS Support</h3>
            <p>Operating system installation, update, and troubleshooting.</p>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about">
    <h2>About Us</h2>
    <p>Our IT Support Management system simplifies IT services. Users can request services, admins can assign employees, and employees can manage service progress. Fast, reliable, professional IT support for all your needs.</p>
</section>

<!-- Footer -->
<footer>
     OPTIFIX is a IT support secvice system Management, course- Web Technology fall 2026
</footer>

<script>
    // Smooth scrolling
    document.querySelectorAll('nav a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
</script>

</body>
</html>
