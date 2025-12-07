<!DOCTYPE html>
<html lang="tr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - BiTaSen' : 'BiTaSen - Bireysel Taşıyıcılar Sendikaları'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Kritik CSS - Sayfa yüklenme flash'ını önler -->
    <style>
        /* Dark mode değişkenleri */
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f8f9fa;
            --bg-card: #ffffff;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --border-color: #e5e7eb;
            --shadow-color: rgba(0,0,0,0.1);
        }
        
        [data-theme="dark"] {
            --bg-primary: #1a1a2e;
            --bg-secondary: #16213e;
            --bg-card: #0f3460;
            --text-primary: #e5e5e5;
            --text-secondary: #a0a0a0;
            --border-color: #2d3748;
            --shadow-color: rgba(0,0,0,0.3);
        }

        /* Varsayılan: Mobil menü butonu GİZLİ, normal menü GÖRÜNÜR */
        .mobile-menu-btn { display: none !important; }
        .nav-menu { 
            display: flex !important; 
            position: static !important;
            width: auto !important;
            height: auto !important;
            background: transparent !important;
            transform: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            overflow: visible !important;
        }
        .mobile-menu-close { display: none !important; }
        .mobile-menu-overlay { display: none !important; }
        
        /* Sadece 768px altında mobil stiller */
        @media (max-width: 768px) {
            .mobile-menu-btn { display: flex !important; }
            .nav-menu { 
                display: none !important;
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                width: 85% !important;
                max-width: 320px !important;
                height: 100vh !important;
                background: var(--bg-primary) !important;
                z-index: 999 !important;
                flex-direction: column !important;
                padding: 70px 0 20px !important;
                overflow-y: auto !important;
                box-shadow: 4px 0 20px var(--shadow-color) !important;
                transform: translateX(-100%) !important;
                transition: transform 0.3s ease !important;
            }
            .nav-menu.active { 
                display: flex !important; 
                transform: translateX(0) !important; 
            }
            .mobile-menu-close { display: flex !important; }
            .search-box { display: none !important; }
            .header-actions { gap: 8px !important; }
            .theme-toggle span, .login-btn span { display: none !important; }
        }
    </style>
    
    <link rel="stylesheet" href="include/assets/css/style.css">
</head>
<body>
    <!-- Duyuru Popup -->
    <div class="announcement-popup" id="announcementPopup">
        <div class="announcement-content">
            <button class="announcement-close" id="announcementClose">
                <i class="fas fa-times"></i>
            </button>
            <div class="announcement-badge">
                <i class="fas fa-bullhorn"></i>
                Önemli Duyuru
            </div>
            <h2 class="announcement-title">Toplu Sözleşme Görüşmeleri Başladı!</h2>
            <p class="announcement-text">
                2025 yılı toplu sözleşme görüşmeleri başlamıştır. Tüm üyelerimizi bilgilendirme toplantısına davet ediyoruz.
            </p>
            <div class="announcement-details">
                <div class="announcement-detail">
                    <i class="fas fa-calendar"></i>
                    <span>15 Aralık 2025, Pazartesi</span>
                </div>
                <div class="announcement-detail">
                    <i class="fas fa-clock"></i>
                    <span>Saat: 14:00</span>
                </div>
                <div class="announcement-detail">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Genel Merkez Toplantı Salonu</span>
                </div>
            </div>
            <div class="announcement-buttons">
                <a href="haber-arsivi.php" class="announcement-btn primary">
                    <i class="fas fa-arrow-right"></i>
                    Detaylı Bilgi
                </a>
                <button class="announcement-btn secondary" id="announcementDismiss">
                    Kapat
                </button>
            </div>
            <label class="announcement-checkbox">
                <input type="checkbox" id="dontShowAgain">
                <span>Bugün bir daha gösterme</span>
            </label>
        </div>
    </div>

    <!-- Üye Giriş Modal -->
    <div class="login-modal" id="loginModal">
        <div class="login-modal-content">
            <button class="login-modal-close" id="loginModalClose">
                <i class="fas fa-times"></i>
            </button>
            
            <div class="login-tabs">
                <button class="login-tab active" data-tab="login">Giriş Yap</button>
                <button class="login-tab" data-tab="register">Üye Ol</button>
            </div>

            <!-- Giriş Formu -->
            <div class="login-form-container active" id="loginForm">
                <div class="login-header">
                    <div class="login-icon">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h2>Üye Girişi</h2>
                    <p>Hesabınıza giriş yapın</p>
                </div>
                
                <form class="login-form" onsubmit="return handleLogin(this)">
                    <div class="form-group">
                        <label>TC Kimlik No / Üye No</label>
                        <div class="input-with-icon">
                            <i class="fas fa-id-card"></i>
                            <input type="text" name="username" placeholder="TC Kimlik veya Üye Numaranız" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Şifre</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" placeholder="Şifreniz" required>
                            <button type="button" class="password-toggle" onclick="togglePassword(this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember">
                            <span>Beni hatırla</span>
                        </label>
                        <a href="#" class="forgot-password">Şifremi unuttum</a>
                    </div>
                    <button type="submit" class="login-submit">
                        <i class="fas fa-sign-in-alt"></i>
                        Giriş Yap
                    </button>
                </form>
            </div>

            <!-- Kayıt Formu -->
            <div class="login-form-container" id="registerForm">
                <div class="login-header">
                    <div class="login-icon register">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h2>Üye Kaydı</h2>
                    <p>Sendikamıza üye olun</p>
                </div>
                
                <form class="login-form" onsubmit="return handleRegister(this)">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Ad</label>
                            <input type="text" name="firstname" placeholder="Adınız" required>
                        </div>
                        <div class="form-group">
                            <label>Soyad</label>
                            <input type="text" name="lastname" placeholder="Soyadınız" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>TC Kimlik No</label>
                        <div class="input-with-icon">
                            <i class="fas fa-id-card"></i>
                            <input type="text" name="tcno" placeholder="11 haneli TC Kimlik No" maxlength="11" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Telefon</label>
                        <div class="input-with-icon">
                            <i class="fas fa-phone"></i>
                            <input type="tel" name="phone" placeholder="05XX XXX XX XX" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>E-posta</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" placeholder="ornek@email.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Şifre</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" placeholder="En az 6 karakter" required>
                        </div>
                    </div>
                    <label class="terms-checkbox">
                        <input type="checkbox" name="terms" required>
                        <span><a href="#">Üyelik sözleşmesi</a> ve <a href="#">KVKK metnini</a> okudum, kabul ediyorum.</span>
                    </label>
                    <button type="submit" class="login-submit register">
                        <i class="fas fa-user-plus"></i>
                        Üye Ol
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header>
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <a href="index.php" class="flex items-center gap-3">
                    <div class="w-12 h-12 gradient-bg rounded-lg flex items-center justify-center text-white font-bold text-xl">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <div>
                        <div class="logo">BiTaSen</div>
                        <div class="logo-subtitle">Bireysel Taşıyıcılar Sendikaları</div>
                    </div>
                </a>
                
                <!-- Header Actions -->
                <div class="header-actions">
                    <!-- Theme Toggle -->
                    <button class="theme-toggle" id="themeToggle" title="Tema Değiştir">
                        <i class="fas fa-moon" id="themeIcon"></i>
                        <span>Tema</span>
                    </button>
                    
                    <!-- Login Button -->
                    <button class="login-btn" id="loginBtn">
                        <i class="fas fa-user"></i>
                        <span>Üye Girişi</span>
                    </button>
                </div>
            </div>
        </div>
    </header>
