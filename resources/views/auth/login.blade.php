<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | e-Hybwel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-page">
    <div class="login-container">
        <!-- Left Side - Illustration -->
        <div class="login-left">
            <div class="illustration-wrapper">
                <img src="{{ asset('images/bglogin1.png') }}" alt="Login Illustration">
                <div class="overlay-content">
                    <h1>Selamat Datang di e-Hybwel</h1>
                    <p>Platform pembelajaran digital untuk masa depan pendidikan yang lebih baik</p>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="login-right">
            <div class="login-card">
                <div class="login-box">
                    <!-- Brand/Logo -->
                    <div class="brand">
                        <i class="fas fa-sun"></i>
                        <span>e-Hybwel</span>
                    </div>

                    <!-- Header -->
                    <div class="login-header">
                        <h2>Masuk ke Akun Anda</h2>
                        <p class="subtitle">Silakan login untuk melanjutkan ke dashboard</p>
                    </div>

                    <!-- Login Form -->
                    <form class="login-form" method="POST" action="#">
                        @csrf
                        
                        <!-- username Input -->
                        <div class="form-group">
                            <label for="username">
                                <i class="fas fa-envelope"></i>
                                Username
                            </label>
                            <div class="input-wrapper">
                                <input 
                                    type="text" 
                                    id="username" 
                                    name="username" 
                                    placeholder="Username / No. BP"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Password Input -->
                        <div class="form-group">
                            <label for="password">
                                <i class="fas fa-lock"></i>
                                Password
                            </label>
                            <div class="input-wrapper password-wrapper">
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    placeholder="Password"
                                    required
                                >
                                <span class="toggle-password">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </span>
                            </div>
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <!-- <div class="form-options">
                            <label class="remember-me">
                                <input type="checkbox" name="remember">
                                <span>Ingat Saya</span>
                            </label>
                            <a href="#" class="forgot-password">Lupa Password?</a>
                        </div> -->

                        <!-- Login Button -->
                        <button type="submit" class="btn-login">
                            <i class="fas fa-sign-in-alt"></i>
                            Masuk
                        </button>

                        <!-- Divider -->
                        <!-- <div class="divider">
                            <span>atau</span>
                        </div> -->

                        <!-- Quick Login Options -->
                        <!-- <div class="quick-login">
                            <button type="button" class="btn-google">
                                <i class="fab fa-google"></i>
                                Login dengan Google
                            </button>
                        </div> -->
                    </form>

                    <!-- Footer Links -->
                    <div class="login-footer">
                        <a href="#" class="guide">
                            <i class="fas fa-question-circle"></i>
                            Panduan Login
                        </a>
                        <span class="separator">|</span>
                        <a href="#" class="support">
                            <i class="fas fa-headset"></i>
                            Bantuan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>