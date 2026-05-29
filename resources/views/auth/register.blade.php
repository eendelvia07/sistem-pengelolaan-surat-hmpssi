<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | HMPSSI</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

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
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, Helvetica, sans-serif;
            position: relative;
            color: white;
            padding: 20px;
        }

        body::before{
            content: '';
            position: absolute;
            width: 650px;
            height: 650px;
            background: #ffc107;
            border-radius: 50%;
            filter: blur(230px);
            opacity: 0.12;
            top: -250px;
            right: -250px;
        }

        .register-card{
            width: 100%;
            max-width: 500px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 28px;
            padding: 45px;
            backdrop-filter: blur(12px);
            position: relative;
            z-index: 10;
            animation: fadeIn 0.7s ease;
        }

        @keyframes fadeIn{

            from{
                opacity: 0;
                transform: translateY(20px);
            }

            to{
                opacity: 1;
                transform: translateY(0);
            }

        }

        .logo{
            width: 90px;
            margin-bottom: 20px;
        }

        .title{
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .subtitle{
            color: #cfcfcf;
            margin-bottom: 35px;
            font-size: 16px;
        }

        .form-control{
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            height: 58px;
            color: white;
            border-radius: 16px;
            padding-right: 50px;
        }

        .form-control:focus{
            background: rgba(255,255,255,0.08);
            color: white;
            border-color: #ffc107;
            box-shadow: none;
        }

        .form-control::placeholder{
            color: #bdbdbd;
        }

        .password-wrapper{
            position: relative;
        }

        .toggle-password{
            position: absolute;
            top: 50%;
            right: 18px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #bdbdbd;
            z-index: 20;
        }

        .toggle-password:hover{
            color: #ffc107;
        }

        .btn-register{
            background: #ffc107;
            border: none;
            height: 58px;
            border-radius: 16px;
            font-weight: 700;
            color: black;
            transition: 0.3s;
        }

        .btn-register:hover{
            background: #ffca2c;
            transform: translateY(-2px);
        }

        a{
            color: #ffc107;
            text-decoration: none;
            transition: 0.3s;
        }

        a:hover{
            color: #ffca2c;
        }

        .back-home{
            display: inline-block;
            margin-top: 18px;
            font-size: 14px;
            color: #cfcfcf;
        }

        .back-home:hover{
            color: white;
        }

        /* RESPONSIVE */

        @media(max-width: 768px){

            .register-card{
                padding: 35px;
            }

            .title{
                font-size: 32px;
            }

        }

        @media(max-width: 576px){

            body{
                padding: 15px;
            }

            .register-card{
                padding: 28px;
                border-radius: 24px;
            }

            .logo{
                width: 75px;
            }

            .title{
                font-size: 28px;
            }

            .subtitle{
                font-size: 15px;
            }

            .form-control{
                height: 54px;
                font-size: 15px;
            }

            .btn-register{
                height: 54px;
            }

        }

    </style>

</head>
<body>

<div class="register-card">

    <div class="text-center">

        <img src="{{ asset('logo/hmpssi.png') }}"
             class="logo"
             alt="Logo HMPSSI">

        <h1 class="title">
            Register
        </h1>

        <p class="subtitle">
            Buat akun Sistem Surat HMPSSI
        </p>

    </div>

    <form method="POST" action="{{ route('register') }}">

        @csrf

        <!-- NAME -->

        <div class="mb-3">

            <input
                type="text"
                name="name"
                class="form-control"
                placeholder="Nama Lengkap"
                required
            >

        </div>

        <!-- EMAIL -->

        <div class="mb-3">

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan Email"
                required
            >

        </div>

        <!-- PASSWORD -->

        <div class="mb-3 password-wrapper">

            <input
                type="password"
                name="password"
                id="password"
                class="form-control"
                placeholder="Masukkan Password"
                required
            >

            <span class="toggle-password" onclick="togglePassword()">
                <i class="fa-solid fa-eye" id="eyeIcon"></i>
            </span>

        </div>

        <!-- CONFIRM PASSWORD -->

        <div class="mb-4 password-wrapper">

            <input
                type="password"
                name="password_confirmation"
                id="confirmPassword"
                class="form-control"
                placeholder="Konfirmasi Password"
                required
            >

            <span class="toggle-password" onclick="toggleConfirmPassword()">
                <i class="fa-solid fa-eye" id="eyeIcon2"></i>
            </span>

        </div>

        <!-- BUTTON -->

        <button type="submit" class="btn btn-register w-100">
            Register
        </button>

        <!-- LOGIN -->

        <div class="text-center mt-4">

            Sudah punya akun?
            <a href="/login">
                Login
            </a>

        </div>

        <!-- BACK -->

        <div class="text-center">

            <a href="/" class="back-home">
                ← Kembali ke Beranda
            </a>

        </div>

    </form>

</div>

<script>

    function togglePassword(){

        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if(password.type === 'password'){

            password.type = 'text';

            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');

        }else{

            password.type = 'password';

            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');

        }

    }

    function toggleConfirmPassword(){

        const password = document.getElementById('confirmPassword');
        const eyeIcon = document.getElementById('eyeIcon2');

        if(password.type === 'password'){

            password.type = 'text';

            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');

        }else{

            password.type = 'password';

            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');

        }

    }

</script>

</body>
</html>