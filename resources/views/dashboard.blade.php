<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Portofolio Bara</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #080d18;
            color: white;
        }

        nav {
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #111827;
            border-bottom: 1px solid #263449;
        }

        nav h2 {
            color: #60a5fa;
            font-size: 23px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        nav a {
            color: #d1d5db;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: #60a5fa;
        }

        .auth-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .auth-btn {
            display: inline-block;
            padding: 10px 20px;
            border: none;
            border-radius: 7px;
            background: #2563eb;
            color: white !important;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .auth-btn:hover {
            background: #1d4ed8;
        }

        .project-btn {
            background: #10b981;
        }

        .project-btn:hover {
            background: #059669;
        }

        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 70px 10%;
            gap: 40px;
        }

        .hero-content {
            max-width: 650px;
        }

        .hero-content .tag {
            color: #60a5fa;
            letter-spacing: 3px;
            font-size: 13px;
            font-weight: bold;
        }

        .hero h1 {
            font-size: 60px;
            margin: 20px 0;
        }

        .hero h1 span {
            color: #3b82f6;
        }

        .hero p {
            color: #9ca3af;
            font-size: 17px;
            line-height: 1.8;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 13px 25px;
            border-radius: 8px;
            text-decoration: none;
            background: #2563eb;
            color: white;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid #3b82f6;
        }

        .profile {
            width: 270px;
            height: 270px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #172554);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 85px;
            font-weight: bold;
            border: 5px solid #1e40af;
            flex-shrink: 0;
        }

        section.content {
            padding: 70px 10%;
            text-align: center;
            background: #111827;
        }

        .section-title {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .section-description {
            color: #9ca3af;
            line-height: 1.8;
            max-width: 650px;
            margin: auto;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 40px;
        }

        .card {
            background: #1f2937;
            padding: 30px 20px;
            border-radius: 12px;
            border: 1px solid #374151;
        }

        .card h3 {
            color: #60a5fa;
            margin-bottom: 12px;
        }

        .card p {
            color: #9ca3af;
            line-height: 1.7;
            font-size: 14px;
        }

        footer {
            padding: 25px;
            text-align: center;
            color: #6b7280;
            font-size: 13px;
        }

        @media (max-width: 750px) {
            .hero {
                flex-direction: column-reverse;
                text-align: center;
            }

            .hero h1 {
                font-size: 42px;
            }

            .hero-buttons {
                justify-content: center;
            }

            .profile {
                width: 180px;
                height: 180px;
                font-size: 60px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .nav-links a:not(.auth-btn) {
                display: none;
            }
        }
    </style>
</head>
<body>

    <nav>
        <h2>PORTOFOLIO BARA.</h2>

        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>

            @auth
                <div class="auth-actions">
                    <a href="{{ route('projects.index') }}" class="auth-btn project-btn">Projects</a>

                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="auth-btn">Logout</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="auth-btn">Login/Register</a>
            @endauth
        </div>
    </nav>

    <section class="hero" id="home">
        <div class="hero-content">
            <div class="tag">WELCOME TO MY PORTFOLIO</div>

            <h1>Hi, I'm <span>Bara.</span></h1>

            <p>
                Saya adalah seorang pelajar yang tertarik dengan
                dunia teknologi, pengembangan website, dan desain.
                Selamat datang di website portofolio pribadi saya.
            </p>

            <div class="hero-buttons">
                <a href="#about" class="btn">About Me</a>
                <a href="#skills" class="btn btn-outline">My Skills</a>
            </div>
        </div>

        <div class="profile">B</div>
    </section>

    <section class="content" id="about">
        <h2 class="section-title">About Me</h2>

        <p class="section-description">
            Halo! Nama saya Bara. Saya senang mempelajari hal baru,
            terutama dalam bidang teknologi dan pengembangan website.
            Website ini merupakan tempat untuk memperkenalkan diri
            serta menampilkan hasil karya saya.
        </p>
    </section>

    <section class="content" id="skills">
        <h2 class="section-title">My Skills</h2>

        <p class="section-description">
            Beberapa bidang yang sedang saya pelajari.
        </p>

        <div class="cards">
            <div class="card">
                <h3>HTML &amp; CSS</h3>
                <p>Mempelajari struktur dan desain tampilan website.</p>
            </div>

            <div class="card">
                <h3>Laravel</h3>
                <p>Mempelajari pengembangan aplikasi web menggunakan Laravel.</p>
            </div>

            <div class="card">
                <h3>Database</h3>
                <p>Mempelajari pengelolaan dan penyimpanan data.</p>
            </div>
        </div>
    </section>

    <footer>
        &copy; 2026 Portofolio Bara. All Rights Reserved.
    </footer>

</body>
</html>