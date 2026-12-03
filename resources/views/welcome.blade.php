
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>NetSpace – Internet Cafe Management System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --blue: #0050d8;
            --blue-dark: #003fae;
            --blue-soft: #e8f1fd;
            --navy: #0b1530;
            --text: #1f2a44;
            --muted: #52607a;
            --border: #e5eaf2;
            --white: #fff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Inter", system-ui, sans-serif;
            color: var(--text);
            background: var(--white);
            line-height: 1.5;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        :focus-visible {
            outline: 3px solid #7aa7ff;
            outline-offset: 2px;
        }

        .container {
            width: min(1160px, 100% - 48px);
            margin-inline: auto;
        }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font: 600 16px/1 "Inter", sans-serif;
            padding: 14px 24px;
            border-radius: 10px;
            border: 2px solid var(--blue);
            transition: background .2s, color .2s;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--blue);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--blue-dark);
            border-color: var(--blue-dark);
        }

        .btn-outline {
            background: #fff;
            color: var(--blue);
        }

        .btn-outline:hover {
            background: var(--blue-soft);
        }

        .btn-lg {
            padding: 16px 30px;
        }

        /* NAVBAR */
        .navbar {
            background: #fff;
            box-shadow: 0 1px 6px rgba(15, 30, 70, .08);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 66px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 26px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -.02em;
        }

        .brand svg {
            width: 34px;
            height: 34px;
            color: var(--blue);
        }

        .nav-actions {
            display: flex;
            gap: 14px;
        }

        .nav-actions .btn {
            padding: 11px 20px;
            font-size: 15px;
        }

        /* HERO */
        .hero {
            background: linear-gradient(
                120deg,
                #f3f8ff 0%,
                #e9f2ff 55%,
                #cfe2fb 100%
            );
            padding: 46px 0 32px;
        }

        .hero .container {
            display: grid;
            grid-template-columns: 1fr 1.25fr;
            gap: 56px;
            align-items: center;
        }

        .badge {
            display: inline-block;
            background: #dbe8fb;
            color: var(--blue);
            font-weight: 600;
            font-size: 14px;
            padding: 8px 17px;
            border-radius: 999px;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-size: clamp(34px, 4vw, 48px);
            line-height: 1.08;
            font-weight: 800;
            letter-spacing: -.03em;
            color: var(--navy);
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 16px;
            color: var(--muted);
            max-width: 540px;
            margin-bottom: 25px;
            line-height: 1.65;
        }

        .hero-img {
            width: 100%;
            aspect-ratio: 1.9 / 1;
            border-radius: 28px;
            overflow: hidden;
            background: #1b1050;
            box-shadow: 0 20px 40px rgba(20, 40, 100, .20);
        }

        .hero-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        /* FEATURES */
        .features {
            padding: 32px 0 34px;
            text-align: center;
        }

        .features h2 {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -.02em;
            color: var(--navy);
        }

        .features .sub {
            color: var(--muted);
            font-weight: 500;
            font-size: 16px;
            margin: 5px 0 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
            text-align: left;
        }

        .card {
            display: flex;
            gap: 18px;
            align-items: flex-start;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 2px 12px rgba(15, 30, 70, .07);
        }

        .icon-box {
            flex: none;
            width: 68px;
            height: 68px;
            display: grid;
            place-items: center;
            background: var(--blue-soft);
            border-radius: 13px;
            color: var(--blue);
        }

        .icon-box svg {
            width: 36px;
            height: 36px;
        }

        .card h3 {
            font-size: 17px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 6px;
            letter-spacing: -.01em;
        }

        .card p {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.5;
        }

        /* CTA */
        .cta {
            background: var(--blue-soft);
            border-radius: 20px;
            padding: 24px;
            text-align: center;
            margin-bottom: 25px;
        }

        .cta h2 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -.02em;
            color: var(--navy);
        }

        .cta p {
            color: var(--muted);
            font-size: 16px;
            margin: 5px 0 16px;
        }

        .cta .btn {
            padding: 13px 30px;
            font-size: 16px;
        }

        /* FOOTER */
        footer {
            background: var(--navy);
            color: #fff;
            padding: 16px 0;
        }

        footer .container {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        footer strong {
            font-weight: 700;
            letter-spacing: .01em;
        }

        footer span {
            color: #dfe6f5;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 960px) {
            .hero .container {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .hero-img {
                max-width: 700px;
                margin-inline: auto;
            }

            .cards {
                grid-template-columns: 1fr;
                gap: 18px;
            }
        }

        @media (max-width: 520px) {
            .container {
                width: min(100% - 32px, 1160px);
            }

            .brand {
                font-size: 21px;
            }

            .brand svg {
                width: 28px;
                height: 28px;
            }

            .nav-actions {
                gap: 7px;
            }

            .nav-actions .btn {
                padding: 9px 12px;
                font-size: 13px;
            }

            .hero {
                padding: 35px 0;
            }

            .hero h1 {
                font-size: 33px;
            }

            .hero-img {
                aspect-ratio: 1.4 / 1;
            }

            .features h2,
            .cta h2 {
                font-size: 24px;
            }

            .card {
                padding: 16px;
            }

            .icon-box {
                width: 55px;
                height: 55px;
            }

            .icon-box svg {
                width: 29px;
                height: 29px;
            }

            .cta {
                padding: 22px 15px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container">
            <a href="{{ url('/') }}" class="brand" aria-label="NetSpace">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <rect x="2" y="3" width="20" height="14" rx="2"/>
                    <path d="M8 21h8M12 17v4"/>
                </svg>
                NetSpace
            </a>

            <nav class="nav-actions" aria-label="Akun">
                <a href="{{ route('login') }}" class="btn btn-outline">
                    Login
                </a>

                <a href="{{ route('register') }}" class="btn btn-primary">
                    Register
                </a>
            </nav>
        </div>
    </header>

    <main>

        <!-- HERO -->
        <section class="hero">
            <div class="container">

                <div>
                    <span class="badge">
                        Internet Cafe Management System
                    </span>

                    <h1>
                        Temukan PC Terbaik untuk Pengalaman Gaming-mu
                    </h1>

                    <p>
                        Tidak perlu khawatir datang ke warnet dan kehabisan PC.
                        Dengan NetSpace, kamu dapat melihat informasi
                        ketersediaan komputer dan melakukan penyewaan
                        dengan lebih mudah.
                    </p>

                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                        Mulai Sekarang

                        <svg width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                    </a>
                </div>

                <div class="hero-img">
                    <img
                        src="{{ asset('images/Gaming PC NetSpace.png') }}"
                        alt="Setup PC gaming NetSpace"
                    >
                </div>

            </div>
        </section>

        <!-- FEATURES -->
        <section class="features">
            <div class="container">

                <h2>Kenapa Menggunakan NetSpace?</h2>

                <p class="sub">
                    Nikmati kemudahan menyewa PC dalam satu platform.
                </p>

                <div class="cards">

                    <!-- FEATURE 1 -->
                    <article class="card">
                        <div class="icon-box">
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <rect x="2" y="3" width="20" height="14" rx="2"/>
                                <path d="M8 21h8M12 17v4"/>
                            </svg>
                        </div>

                        <div>
                            <h3>Informasi PC</h3>
                            <p>
                                Lihat informasi komputer, spesifikasi,
                                harga, dan ketersediaannya.
                            </p>
                        </div>
                    </article>

                    <!-- FEATURE 2 -->
                    <article class="card">
                        <div class="icon-box">
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2"/>
                                <path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/>
                            </svg>
                        </div>

                        <div>
                            <h3>Penyewaan Mudah</h3>
                            <p>
                                Pilih komputer dan lakukan pemesanan
                                melalui sistem NetSpace.
                            </p>
                        </div>
                    </article>

                    <!-- FEATURE 3 -->
                    <article class="card">
                        <div class="icon-box">
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <rect x="2" y="5" width="20" height="14" rx="3"/>
                                <path d="M2 10h20M6 15h4"/>
                            </svg>
                        </div>

                        <div>
                            <h3>Pembayaran Praktis</h3>
                            <p>
                                Kelola pembayaran penyewaan melalui
                                satu platform yang terintegrasi.
                            </p>
                        </div>
                    </article>

                </div>
            </div>
        </section>

        <!-- CTA -->
        <div class="container">
            <section class="cta">
                <h2>Siap Memulai Pengalamanmu?</h2>

                <p>
                    Bergabung dengan NetSpace dan temukan PC
                    yang sesuai kebutuhanmu.
                </p>

                <a href="{{ route('register') }}" class="btn btn-primary">
                    Daftar Sekarang
                </a>
            </section>
        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div>
                <strong>NETSPACE</strong> &copy; {{ date('Y') }}
            </div>

            <span>Internet Cafe Management System</span>
        </div>
    </footer>

</body>
</html>
