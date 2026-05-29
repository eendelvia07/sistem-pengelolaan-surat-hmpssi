<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMPSSI | Sistem Surat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body{
            overflow-x: hidden;
        }

        body{
            background: #0d0d0d;
            color: white;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* NAVBAR */

        .navbar-custom{
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            padding: 18px 0;
            background: rgba(0,0,0,0.45);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .brand{
            font-size: 30px;
            font-weight: 800;
            color: #ffc107;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .nav-buttons{
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* BUTTON */

        .btn-login{
            background: #ffc107;
            color: black;
            padding: 12px 30px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-login:hover{
            background: #ffca2c;
            color: black;
            transform: translateY(-2px);
        }

        .btn-register{
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            padding: 12px 30px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-register:hover{
            background: white;
            color: black;
            transform: translateY(-2px);
        }

        /* HERO */

        .hero{
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            padding-top: 120px;
            padding-bottom: 60px;
        }

        .hero::before{
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: #ffc107;
            border-radius: 50%;
            filter: blur(220px);
            opacity: 0.12;
            top: -250px;
            left: -180px;
        }

        .glass-box{
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 28px;
            padding: 50px;
            backdrop-filter: blur(12px);
            position: relative;
            z-index: 10;
        }

        .hero-title{
            font-size: 72px;
            font-weight: 800;
            line-height: 1.1;
        }

        .hero-title span{
            color: #ffc107;
        }

        .hero-subtitle{
            margin-top: 25px;
            font-size: 20px;
            line-height: 1.9;
            color: #d1d1d1;
            max-width: 650px;
        }

        .hero-buttons{
            margin-top: 40px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        /* IMAGE */

        .hero-image{
            width: 100%;
            max-width: 480px;
            height: auto;
            object-fit: contain;
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float{

            0%{
                transform: translateY(0px);
            }

            50%{
                transform: translateY(-15px);
            }

            100%{
                transform: translateY(0px);
            }

        }

        /* RESPONSIVE */

        @media(max-width: 1200px){

            .hero-title{
                font-size: 60px;
            }

        }

        @media(max-width: 992px){

            .hero{
                text-align: center;
            }

            .glass-box{
                padding: 40px;
            }

            .hero-title{
                font-size: 52px;
            }

            .hero-subtitle{
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons{
                justify-content: center;
            }

            .hero-image{
                margin-top: 60px;
                max-width: 340px;
            }

        }

        @media(max-width: 768px){

            .navbar-custom{
                padding: 15px 0;
            }

            .brand{
                font-size: 24px;
            }

            .hero{
                padding-top: 140px;
            }

            .glass-box{
                padding: 30px;
            }

            .hero-title{
                font-size: 42px;
            }

            .hero-subtitle{
                font-size: 17px;
                line-height: 1.8;
            }

            .btn-login,
            .btn-register{
                width: 100%;
                text-align: center;
            }

            .hero-buttons{
                flex-direction: column;
            }

        }

        @media(max-width: 576px){

            .hero-title{
                font-size: 34px;
            }

            .glass-box{
                padding: 25px;
                border-radius: 22px;
            }

            .hero-subtitle{
                font-size: 16px;
            }

            .hero-image{
                max-width: 260px;
            }

            .nav-buttons{
                gap: 8px;
            }

        }

    </style>

</head>
<body>

<!-- NAVBAR -->

<nav class="navbar-custom">

    <div class="container d-flex justify-content-between align-items-center">

        <a href="/" class="brand">
            HMPSSI
        </a>

        <div class="nav-buttons">

            <a href="/login" class="btn-login">
                Login
            </a>

            <a href="/register" class="btn-register">
                Register
            </a>

        </div>

    </div>

</nav>

<!-- HERO -->

<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <!-- LEFT -->

            <div class="col-lg-6 mb-5 mb-lg-0">

                <div class="glass-box">

                    <h1 class="hero-title">
                        Sistem Surat
                        <span>HMPSSI</span>
                    </h1>

                    <p class="hero-subtitle">
                        Sistem pengelolaan surat masuk dan surat keluar
                        Himpunan Mahasiswa Program Studi Sistem Informasi
                        berbasis web yang modern, responsive, aman,
                        dan terintegrasi.
                    </p>

                    <div class="hero-buttons">

                        <a href="/login" class="btn-login">
                            Mulai Sekarang
                        </a>

                        <a href="/register" class="btn-register">
                            Buat Akun
                        </a>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="col-lg-6 text-center">

                <img
                    src="{{ asset('logo/hmpssi.png') }}"
                    class="hero-image"
                    alt="Logo HMPSSI"
                >

            </div>

        </div>

    </div>

</section>

</body>
</html>