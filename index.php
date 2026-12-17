
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Market Is Market | Explore. Play. Complete. Earn.</title>

    <meta name="description" content="Discover affiliate products, online offers, interesting articles and games at Market Is Market.">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #080808;
            color: #ffffff;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        :root {
            --gold: #d4af37;
            --dark-gold: #a88722;
            --muted: #aaaaaa;
            --card: #141414;
        }

        header {
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #242424;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--gold);
        }

        nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        nav a {
            color: #dddddd;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: var(--gold);
        }

        .nav-button {
            background: var(--gold);
            color: #000;
            padding: 10px 18px;
            border-radius: 5px;
            font-weight: bold;
        }

        .hero {
            text-align: center;
            padding: 105px 20px 85px;
            background: radial-gradient(ellipse at top, #29200b 0%, #080808 65%);
        }

        .hero-label {
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 12px;
            font-weight: bold;
        }

        .hero h1 {
            font-size: clamp(38px, 6vw, 65px);
            line-height: 1.15;
            margin: 20px auto;
            max-width: 850px;
        }

        .hero h1 span {
            color: var(--gold);
        }

        .hero p {
            color: var(--muted);
            max-width: 600px;
            margin: 0 auto 30px;
            font-size: 16px;
        }

        .primary-button {
            display: inline-block;
            background: var(--gold);
            color: #000;
            padding: 14px 28px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .primary-button:hover {
            background: #f0ce59;
            transform: translateY(-2px);
        }

        .section {
            padding: 65px 8%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-heading h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .section-heading p {
            color: var(--muted);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .feature-card {
            background: var(--card);
            border: 1px solid #292929;
            border-radius: 10px;
            padding: 28px 22px;
            transition: 0.2s;
        }

        .feature-card:hover {
            border-color: var(--gold);
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 34px;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            color: var(--gold);
            font-size: 19px;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 14px;
            min-height: 65px;
        }

        .feature-card a {
            display: inline-block;
            color: var(--gold);
            text-decoration: none;
            margin-top: 18px;
            font-weight: bold;
            font-size: 14px;
        }

        .about {
            text-align: center;
            background: #111111;
            padding: 60px 20px;
        }

        .about h2 {
            color: var(--gold);
            margin-bottom: 15px;
            font-size: 28px;
        }

        .about p {
            max-width: 650px;
            margin: auto;
            color: var(--muted);
        }

        .notice {
            color: #b9a66b;
            font-size: 12px;
            margin-top: 18px;
        }

        footer {
            text-align: center;
            padding: 28px 15px;
            border-top: 1px solid #242424;
            color: var(--muted);
            font-size: 13px;
        }

        footer strong {
            color: var(--gold);
        }

        @media (max-width: 900px) {
            .features {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 18px 5%;
                flex-wrap: wrap;
                gap: 15px;
            }

            nav {
                gap: 14px;
                flex-wrap: wrap;
            }

            nav a {
                font-size: 12px;
            }

            .hero {
                padding: 75px 20px;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 50px 6%;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">Market Is Market.</div>

        <nav>
            <a href="index.php">Home</a>
            <a href="#explore">Explore</a>
            <a href="#about">About</a>
            <a href="login.php">Login</a>
            <a href="register.php" class="nav-button">Get Started</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-label">Welcome to Market Is Market</div>

        <h1>
            Discover Opportunities.<br>
            <span>Explore, Play & Earn.</span>
        </h1>

        <p>
            Explore affiliate products, discover online offers,
            read interesting articles and enjoy simple games.
            Your next opportunity starts here.
        </p>

        <a href="register.php" class="primary-button">
            Create Your Account
        </a>
    </section>

    <section class="section" id="explore">

        <div class="section-heading">
            <h2>Explore What You Can Do</h2>
            <p>Find opportunities and activities in one place.</p>
        </div>

        <div class="features">

            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>Affiliate Marketing</h3>
                <p>
                    Discover products, share your personal
                    referral links and earn commissions on
                    verified sales.
                </p>
                <a href="affiliate.php">Explore Affiliates →</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🎯</div>
                <h3>Tasks & Offers</h3>
                <p>
                    Discover available online offers and
                    complete qualifying activities for
                    potential rewards.
                </p>
                <a href="offers.php">Explore Offers →</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📚</div>
                <h3>Read Articles</h3>
                <p>
                    Discover useful information, interesting
                    stories and articles across different
                    topics.
                </p>
                <a href="articles.php">Read Articles →</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🎮</div>
                <h3>Play Games</h3>
                <p>
                    Take a break, enjoy simple browser games
                    and discover fun challenges.
                </p>
                <a href="games/index.php">Play Games →</a>
            </div>

        </div>
    </section>

    <section class="about" id="about">
        <h2>One Platform. More Opportunities.</h2>

        <p>
            Market Is Market brings online opportunities,
            entertainment and useful content together.
            Create an account and discover what's available.
        </p>

        <p class="notice">
            Demo notice: Earning, reward and payment features
            are not active yet. Rewards will only be offered
            when the relevant systems are ready and verified.
        </p>
    </section>

    <footer>
        <p><strong>Market Is Market</strong></p>
        <p>Explore. Play. Complete. Earn.</p>
        <p>&copy; 2026 Market Is Market. All rights reserved.</p>
    </footer>

</body>
</html>

