<x-guest-layout>
    <x-slot name="title">
        Register - SIDA BEBEK
    </x-slot>

    <div class="register-container">
        <!-- Background Animation -->
        <div class="register-bg-animation">
            <div class="floating-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
                <div class="shape shape-4"></div>
                <div class="shape shape-5"></div>
            </div>
        </div>

        <!-- Register Card -->
        <div class="register-card">
            <div class="register-header">
                <div class="logo-container">
                    <img src="{{ asset((setting('logo')) ? '/storage/'.setting('logo') : 'dist/img/logo/logo2.png') }}" alt="SIDA BEBEK Logo" class="register-logo">
                </div>
                <h1 class="register-title">Daftar Akun</h1>
                <p class="register-subtitle">Buat akun baru untuk mengakses Sistem Diagnosa Penyakit Bebek</p>
            </div>

            <!-- Alert Error -->
            <x-alert-error/>

            <!-- Register Form -->
            <form action="{{ route('register') }}" method="POST" class="register-form">
                @csrf

                <div class="form-group">
                    <div class="input-group">
                        <div class="input-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <input type="text" 
                               name="name" 
                               class="form-control register-input" 
                               placeholder="Masukkan nama lengkap"
                               value="{{ old('name') }}"
                               required>
                    </div>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <div class="input-icon">
                            <i class="fas fa-at"></i>
                        </div>
                        <input type="text" 
                               name="username" 
                               class="form-control register-input" 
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
                               class="form-control register-input" 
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
                    <div class="input-group">
                        <div class="input-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" 
                               name="password_confirmation" 
                               class="form-control register-input" 
                               placeholder="Konfirmasi password"
                               required>
                        <div class="password-toggle">
                            <i class="fas fa-eye"></i>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="terms-checkbox">
                        <label class="checkbox-container">
                            <input type="checkbox" name="terms" required>
                            <span class="checkmark"></span>
                            Saya setuju dengan <a href="#" class="terms-link">Syarat & Ketentuan</a> dan <a href="#" class="terms-link">Kebijakan Privasi</a>
                        </label>
                    </div>
                </div>

                <button type="submit" class="register-btn">
                    <span class="btn-text">Daftar Sekarang</span>
                    <span class="btn-icon">
                        <i class="fas fa-user-plus"></i>
                    </span>
                </button>
            </form>

            <div class="register-footer">
                <div class="divider">
                    <span>atau</span>
                </div>
                <div class="login-link">
                    <p>Sudah punya akun? <a href="{{ route('login') }}" class="login-btn-link">Masuk Sekarang</a></p>
                </div>
            </div>
        </div>

        <!-- Benefits Section -->
        <div class="benefits-section">
            <div class="benefit-item">
                <div class="benefit-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Aman & Terpercaya</h3>
                <p>Data Anda dilindungi dengan sistem keamanan yang tinggi</p>
            </div>
            <div class="benefit-item">
                <div class="benefit-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Gratis Selamanya</h3>
                <p>Akses penuh ke semua fitur tanpa biaya apapun</p>
            </div>
        </div>
    </div>

    <style>
    /* Modern Register Styles */
    .register-container {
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
    .register-bg-animation {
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

    /* Register Card */
    .register-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 500px;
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

    /* Register Header */
    .register-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .logo-container {
        margin-bottom: 1.5rem;
    }

    .register-logo {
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

    .register-title {
        font-size: 2rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .register-subtitle {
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

    .register-input {
        padding: 1rem 1rem 1rem 3rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
    }

    .register-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
        background: rgba(255, 255, 255, 1);
    }

    .register-input:focus + .input-icon {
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

    /* Terms Checkbox */
    .terms-checkbox {
        display: flex;
        align-items: flex-start;
    }

    .checkbox-container {
        display: flex;
        align-items: flex-start;
        cursor: pointer;
        font-size: 0.9rem;
        color: #4a5568;
        line-height: 1.4;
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
        margin-top: 0.1rem;
        position: relative;
        transition: all 0.3s ease;
        flex-shrink: 0;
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

    .terms-link {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .terms-link:hover {
        color: #764ba2;
        text-decoration: underline;
    }

    /* Register Button */
    .register-btn {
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

    .register-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s ease;
    }

    .register-btn:hover::before {
        left: 100%;
    }

    .register-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }

    .register-btn:active {
        transform: translateY(0);
    }

    .btn-icon {
        transition: transform 0.3s ease;
    }

    .register-btn:hover .btn-icon {
        transform: translateX(3px);
    }

    /* Register Footer */
    .register-footer {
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

    .login-link p {
        margin: 0;
        color: #4a5568;
        font-size: 0.9rem;
    }

    .login-btn-link {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .login-btn-link:hover {
        color: #764ba2;
        text-decoration: underline;
    }

    /* Benefits Section */
    .benefits-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
        position: relative;
        z-index: 2;
    }

    .benefit-item {
        text-align: center;
        color: white;
        padding: 1.5rem;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .benefit-item:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.15);
    }

    .benefit-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        color: rgba(255, 255, 255, 0.9);
    }

    .benefit-item h3 {
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .benefit-item p {
        font-size: 0.9rem;
        opacity: 0.9;
        margin: 0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .register-container {
            padding: 1rem;
        }

        .register-card {
            padding: 2rem;
        }

        .benefits-section {
            grid-template-columns: 1fr;
            margin-top: 2rem;
        }

        .register-title {
            font-size: 1.5rem;
        }

        .register-logo {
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
        const passwordToggles = document.querySelectorAll('.password-toggle');
        const passwordInputs = document.querySelectorAll('input[type="password"]');
        
        passwordToggles.forEach((toggle, index) => {
            if (passwordInputs[index]) {
                toggle.addEventListener('click', function() {
                    const input = passwordInputs[index];
                    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                    input.setAttribute('type', type);
                    
                    const icon = this.querySelector('i');
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                });
            }
        });

        // Form submission animation
        const registerForm = document.querySelector('.register-form');
        const registerBtn = document.querySelector('.register-btn');
        
        if (registerForm && registerBtn) {
            registerForm.addEventListener('submit', function() {
                registerBtn.innerHTML = '<span class="btn-text">Memproses...</span><span class="btn-icon"><i class="fas fa-spinner fa-spin"></i></span>';
                registerBtn.disabled = true;
            });
        }

        // Input focus effects
        const inputs = document.querySelectorAll('.register-input');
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
