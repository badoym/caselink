<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>PNP Manjuyod</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    
        <!-- Styles -->

        <style>
            body, html {
                margin: 0;
                padding: 0;
                height: 100%;
                overflow: hidden;
            }

            .hero {
                min-height: calc(100vh - 56px); /* minus navbar height */
                background-image: url('{{ asset('images/9-F.png') }}');
                background-size: cover;
                background-position: center center;
                background-repeat: no-repeat;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .hero-text {
                text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
            }

            /* Second page padding */
            .section {
                padding: 80px 20px;
            }
        </style>
    </head>
    <body class="antialiased">

        <!-- NAVBAR -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand font-bold text-yellow-600 d-flex align-items-center" href="{{ url('/') }}">
                    <img src="{{ asset('images/PNP.png') }}" 
                        alt="Mama Lit's Logo" 
                        style="width: 25px; height: auto; margin-right: 10px;">
                    <span>Philippine National Police of Manjuyod</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                    @if (Route::has('login'))
                        <ul class="navbar-nav mb-2 mb-lg-0">
                            @auth
                                <li class="nav-item">
                                    <a href="{{ url('/home') }}" class="nav-link text-yellow-600 font-semibold">Dashboard</a>
                                </li>
                            @else
                                @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a href="{{ route('register') }}" class="nav-link text-yellow-600 font-semibold" style="font-weight: bold;">Register</a>
                                    </li>
                                @endif
                            @endauth
                        </ul>
                    @endif
                </div>
            </div>
        </nav>

        <!-- HERO SECTION (FULL PAGE IMAGE) -->
        <section class="hero">
            <div class="container">
                <div class="row align-items-center w-100">

                    <!-- LEFT COLUMN - LOGO / BRANDING -->
                    <div class="col-md-6 text-center text-md-center hero-text mb-4 mb-md-0">
                        <img src="{{ asset('images/PNP.png') }}" 
                            alt="PNP Logo"
                            style="width: 150px; margin-bottom: 20px; item-align:center; align-items: center;">

                        <h1 class="text-white font-weight-bold ">
                            CaseLink System
                        </h1>
                        <p class="text-white">
                            Philippine National Police – Manjuyod
                        </p>
                    </div>

                    <!-- RIGHT COLUMN - LOGIN -->
                    <div class="col-md-6">
                        <div class="card p-4 border-0" style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">
                            <h4 class="text-center mb-1 fw-semibold">Welcome Back</h4>
                            <p class="text-center text-muted mb-4">Please login to your account</p>
                            <hr>
                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="form-group">
                                    <label class="form-label small text-muted">Email address</label>
                                    <input type="email" name="email"
                                        class="form-control"
                                        placeholder="you@example.com"
                                        required autofocus>
                                </div>

                                <div class="form-group">
                                    <label class="form-label small text-muted">Password</label>
                                    <input type="password" name="password"
                                        class="form-control"
                                        placeholder="••••••••"
                                        required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    Login
                                </button>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </section>


    </body>
</html>
