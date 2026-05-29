<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title')
    </title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

    {{-- AdminLTE --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{
            background: #1f232a !important;
            color: white;
            overflow-x: hidden;
        }

        .wrapper{
            background: #1f232a;
        }

        /* SIDEBAR */
        .main-sidebar{
            background: #111111 !important;
            border-right: 1px solid rgba(255,255,255,0.05);
        }

        .brand-link{
            background: #111111 !important;
            border-bottom: 1px solid rgba(255,255,255,0.08) !important;
            text-align: center;
        }

        .brand-text{
            color: #ffffff !important;
            font-weight: bold;
        }

        /* NAVBAR */
        .main-header{
            background: #2b3035 !important;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .main-header .nav-link{
            color: white !important;
        }

        /* CONTENT */
        .content-wrapper{
            background: #343a40 !important;
            min-height: 100vh;
            padding-bottom: 20px;
        }

        /* CARD */
        .card{
            background: #2b3035 !important;
            border: none !important;
            color: white;
        }

        /* TEXT */
        .text-muted{
            color: #cfcfcf !important;
        }

        /* SIDEBAR MENU */
        .nav-sidebar .nav-link{
            border-radius: 12px;
            margin-bottom: 6px;
            color: #d1d1d1 !important;
            transition: 0.3s;
        }

        .nav-sidebar .nav-link:hover{
            background: rgba(255,193,7,0.15);
            color: #ffc107 !important;
        }

        .nav-sidebar .nav-link.active{
            background: #ffc107 !important;
            color: black !important;
            font-weight: bold;
        }

        .nav-header{
            color: #9ca3af !important;
            font-size: 13px;
            margin-top: 10px;
        }

        /* FOOTER */
        .main-footer{
            background: #2b3035 !important;
            border-top: 1px solid rgba(255,255,255,0.05);
            color: #d1d1d1;
        }

        /* MOBILE */
        @media(max-width: 768px){

            .content-wrapper{
                padding-top: 10px;
            }

            .content-header h1{
                font-size: 24px;
            }

            .card-body{
                padding: 1rem;
            }

        }

    </style>

    @yield('css')

</head>

<body class="hold-transition sidebar-mini layout-fixed dark-mode">

<div class="wrapper">

    {{-- NAVBAR --}}
    @include('layouts.navbar')

    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- CONTENT --}}
    <div class="content-wrapper">

        <section class="content pt-4">

            <div class="container-fluid">

                @yield('content')

            </div>

        </section>

    </div>

    {{-- FOOTER --}}
    @include('layouts.footer')

</div>

{{-- JQuery --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

{{-- Bootstrap --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- AdminLTE --}}
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

@yield('js')

</body>
</html>
