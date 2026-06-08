<x-guest-layout>
    <x-slot name="title">
        Login - SIDA BEBEK
    </x-slot>

    <div class="login-container">
        <!-- Background Animation -->
        <div class="login-bg-animation">
            <div class="floating-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
                <div class="shape shape-4"></div>
                <div class="shape shape-5"></div>
            </div>
        </div>

        <!-- Login Card -->
        <div class="login-card">
            <div class="login-header">
                <div class="logo-container">
                    <img src="{{ asset((setting('logo')) ? '/storage/'.setting('logo') : 'dist/img/logo/logo2.png') }}" alt="SIDA BEBEK Logo" class="login-logo">
                </div>
                <h1 class="login-title">Selamat Datang</h1>
                <p class="login-subtitle">Masuk ke Sistem Diagnosa Penyakit Bebek</p>
            </div>

            <!-- Alert Error -->
            <x-alert-error/>

            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST" class="login-form">
                @csrf

                <div class="form-group">
                    <div class="input-group">
                        <div class="input-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <input type="text" 
                               name="username" 
                               class="form-control login-input" 
                               placeholder="Masukkan username"
                               value="{{ old('username') }}"
                               required>
                    </div>
                    @error('username')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <div class="input-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" 
                               name="password" 
                               class="form-control login-input" 
                               placeholder="Masukkan password"
                               required>
                        <div class="password-toggle">
                            <i class="fas fa-eye"></i>
                        </div>
                    </div>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="remember-me">
                        <label class="checkbox-container">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span class="checkmark"></span>
                            Ingat saya
                        </label>
                    </div>
                </div>

                <button type="submit" class="login-btn">
                    <span class="btn-text">Masuk</span>
                    <span class="btn-icon">
                        <i class="fas fa-sign-in-alt"></i>
                    </span>
                </button>
            </form>

            <div class="login-footer">
                <div class="divider">
                    <span>atau</span>
                </div>
                <div class="register-link">
                    <p>Belum punya akun? <a href="{{ route('register') }}" class="register-btn">Daftar Sekarang</a></p>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="features-section">
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <h3>Diagnosa Akurat</h3>
                <p>Sistem pakar yang dapat mendiagnosa penyakit bebek dengan akurat</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Riwayat Lengkap</h3>
                <p>Menyimpan dan melacak riwayat diagnosa dengan detail</p>
            </div>
        </div>
    </div>

    <style>
    /* Modern Login Styles */
    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        overflow: hidden;
        padding: 2rem;
    }

    /* Background Animation */
    .login-bg-animation {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    }

    .floating-shapes {
        position: relative;
        width: 100%;
        height: 100%;
    }

    .shape {
        position: absolute;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    .shape-1 {
        width: 80px;
        height: 80px;
        top: 20%;
        left: 10%;
        animation-delay: 0s;
    }

    .shape-2 {
        width: 120px;
        height: 120px;
        top: 60%;
        right: 10%;
        animation-delay: 2s;
    }

    .shape-3 {
        width: 60px;
        height: 60px;
        bottom: 20%;
        left: 20%;
        animation-delay: 4s;
    }

    .shape-4 {
        width: 100px;
        height: 100px;
        top: 10%;
        right: 30%;
        animation-delay: 1s;
    }

    .shape-5 {
        width: 40px;
        height: 40px;
        bottom: 40%;
        right: 20%;
        animation-delay: 3s;
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0px) rotate(0deg);
        }
        50% {
            transform: translateY(-20px) rotate(180deg);
        }
    }

    /* Login Card */
    .login-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 450px;
        position: relative;
        z-index: 2;
        animation: slideInUp 0.8s ease-out;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Login Header */
    .login-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .logo-container {
        margin-bottom: 1.5rem;
    }

    .login-logo {
        width: 80px;
        height: 80px;
        object-fit: contain;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
        animation: logoFloat 3s ease-in-out infinite;
    }

    @keyframes logoFloat {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    .login-title {
        font-size: 2rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .login-subtitle {
        color: #718096;
        font-size: 1rem;
        margin: 0;
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .input-group {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-icon {
        position: absolute;
        left: 1rem;
        color: #a0aec0;
        z-index: 2;
        transition: all 0.3s ease;
    }

    .login-input {
        padding: 1rem 1rem 1rem 3rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
    }

    .login-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
        background: rgba(255, 255, 255, 1);
    }

    .login-input:focus + .input-icon {
        color: #667eea;
    }

    .password-toggle {
        position: absolute;
        right: 1rem;
        color: #a0aec0;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 2;
    }

    .password-toggle:hover {
        color: #667eea;
    }

    /* Remember Me */
    .remember-me {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .checkbox-container {
        display: flex;
        align-items: center;
        cursor: pointer;
        font-size: 0.9rem;
        color: #4a5568;
    }

    .checkbox-container input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
    }

    .checkmark {
        height: 20px;
        width: 20px;
        background-color: #e2e8f0;
        border-radius: 4px;
        margin-right: 0.5rem;
        position: relative;
        transition: all 0.3s ease;
    }

    .checkbox-container:hover input ~ .checkmark {
        background-color: #cbd5e0;
    }

    .checkbox-container input:checked ~ .checkmark {
        background-color: #667eea;
    }

    .checkmark:after {
        content: "";
        position: absolute;
        display: none;
    }

    .checkbox-container input:checked ~ .checkmark:after {
        display: block;
    }

    .checkbox-container .checkmark:after {
        left: 7px;
        top: 3px;
        width: 5px;
        height: 10px;
        border: solid white;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    /* Login Button */
    .login-btn {
        width: 100%;
        padding: 1rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 12px;
        color: white;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .login-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s ease;
    }

    .login-btn:hover::before {
        left: 100%;
    }

    .login-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }

    .login-btn:active {
        transform: translateY(0);
    }

    .btn-icon {
        transition: transform 0.3s ease;
    }

    .login-btn:hover .btn-icon {
        transform: translateX(3px);
    }

    /* Login Footer */
    .login-footer {
        margin-top: 2rem;
        text-align: center;
    }

    .divider {
        position: relative;
        margin: 1.5rem 0;
    }

    .divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: #e2e8f0;
    }

    .divider span {
        background: rgba(255, 255, 255, 0.95);
        padding: 0 1rem;
        color: #718096;
        font-size: 0.9rem;
    }

    .register-link p {
        margin: 0;
        color: #4a5568;
        font-size: 0.9rem;
    }

    .register-btn {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .register-btn:hover {
        color: #764ba2;
        text-decoration: underline;
    }

    /* Features Section */
    .features-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
        position: relative;
        z-index: 2;
    }

    .feature-item {
        text-align: center;
        color: white;
        padding: 1.5rem;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .feature-item:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.15);
    }

    .feature-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        color: rgba(255, 255, 255, 0.9);
    }

    .feature-item h3 {
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .feature-item p {
        font-size: 0.9rem;
        opacity: 0.9;
        margin: 0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .login-container {
            padding: 1rem;
        }

        .login-card {
            padding: 2rem;
        }

        .features-section {
            grid-template-columns: 1fr;
            margin-top: 2rem;
        }

        .login-title {
            font-size: 1.5rem;
        }

        .login-logo {
            width: 60px;
            height: 60px;
        }
    }

    /* Error Styles */
    .text-danger {
        color: #e53e3e !important;
        font-size: 0.85rem;
        margin-top: 0.25rem;
        display: block;
    }

    /* Alert Styles */
    .alert {
        border-radius: 12px;
        border: none;
        margin-bottom: 1.5rem;
        padding: 1rem;
    }

    .alert-danger {
        background: rgba(229, 62, 62, 0.1);
        color: #e53e3e;
        border-left: 4px solid #e53e3e;
    }

    .alert-success {
        background: rgba(72, 187, 120, 0.1);
        color: #48bb78;
        border-left: 4px solid #48bb78;
    }
    </style>

    <script>
    // Password toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const passwordToggle = document.querySelector('.password-toggle');
        const passwordInput = document.querySelector('input[name="password"]');
        
        if (passwordToggle && passwordInput) {
            passwordToggle.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                const icon = this.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
        }

        // Form submission animation
        const loginForm = document.querySelector('.login-form');
        const loginBtn = document.querySelector('.login-btn');
        
        if (loginForm && loginBtn) {
            loginForm.addEventListener('submit', function() {
                loginBtn.innerHTML = '<span class="btn-text">Memproses...</span><span class="btn-icon"><i class="fas fa-spinner fa-spin"></i></span>';
                loginBtn.disabled = true;
            });
        }

        // Input focus effects
        const inputs = document.querySelectorAll('.login-input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.querySelector('.input-icon').style.color = '#667eea';
            });
            
            input.addEventListener('blur', function() {
                if (!this.value) {
                    this.parentElement.querySelector('.input-icon').style.color = '#a0aec0';
                }
            });
        });
    });
    </script>
</x-guest-layout>
