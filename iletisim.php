<?php
$pageTitle = 'İletişim';
include 'include/moduller/header.php';
include 'include/menu/menu.php';
?>

    <style>
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin: 40px 0;
        }
        .contact-info-card {
            background: white;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .contact-info-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid #e5e7eb;
        }
        .contact-info-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        .contact-info-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #1a472a 0%, #0d2818 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            flex-shrink: 0;
        }
        .contact-info-content h4 {
            font-weight: 700;
            color: #1a472a;
            margin-bottom: 6px;
        }
        .contact-info-content p {
            color: #6b7280;
            line-height: 1.6;
        }
        .contact-info-content a {
            color: #1a472a;
            text-decoration: none;
        }
        .contact-info-content a:hover {
            text-decoration: underline;
        }
        .map-container {
            background: #e5e7eb;
            height: 300px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            font-size: 18px;
            margin-top: 24px;
        }
        .social-links {
            display: flex;
            gap: 12px;
            margin-top: 12px;
        }
        .social-link {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, #1a472a 0%, #0d2818 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            transition: all 0.3s ease;
        }
        .social-link:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(26, 71, 42, 0.3);
        }
        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="max-w-7xl mx-auto px-4">
            <span class="breadcrumb-item">
                <a href="index.php">Anasayfa</a>
                <i class="fas fa-chevron-right" style="font-size: 12px;"></i>
            </span>
            <span class="breadcrumb-item active">İletişim</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="page-title">İletişim</h1>
        <p class="page-subtitle">Bize ulaşmak için aşağıdaki iletişim bilgilerini kullanabilirsiniz.</p>

        <div class="contact-grid">
            <!-- İletişim Bilgileri -->
            <div class="contact-info-card">
                <h2 style="font-size: 24px; font-weight: 700; color: #1a472a; margin-bottom: 24px;">İletişim Bilgileri</h2>

                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-info-content">
                        <h4>Adres</h4>
                        <p>Ankara Caddesi No: 45<br>Fatih, İstanbul 34000<br>Türkiye</p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-info-content">
                        <h4>Telefon</h4>
                        <p>
                            <a href="tel:+902123114242">+90 212 311 4242</a><br>
                            <a href="tel:+902123114243">+90 212 311 4243</a>
                        </p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-info-content">
                        <h4>E-mail</h4>
                        <p>
                            <a href="mailto:info@bitasen.org.tr">info@bitasen.org.tr</a><br>
                            <a href="mailto:iletisim@bitasen.org.tr">iletisim@bitasen.org.tr</a>
                        </p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="contact-info-content">
                        <h4>Çalışma Saatleri</h4>
                        <p>
                            Pazartesi - Cuma: 09:00 - 18:00<br>
                            Cumartesi: 09:00 - 13:00<br>
                            Pazar: Kapalı
                        </p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <i class="fas fa-share-alt"></i>
                    </div>
                    <div class="contact-info-content">
                        <h4>Sosyal Medya</h4>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- İletişim Formu -->
            <div class="contact-info-card">
                <h2 style="font-size: 24px; font-weight: 700; color: #1a472a; margin-bottom: 24px;">Bize Yazın</h2>

                <form id="contactForm">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Ad Soyad <span class="form-required">*</span></label>
                        <input type="text" class="form-input" placeholder="Adınız Soyadınız" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">E-mail <span class="form-required">*</span></label>
                        <input type="email" class="form-input" placeholder="ornek@email.com" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Konu <span class="form-required">*</span></label>
                        <input type="text" class="form-input" placeholder="Mesajınızın konusu" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label class="form-label">Mesaj <span class="form-required">*</span></label>
                        <textarea class="form-textarea" placeholder="Mesajınızı yazın..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Gönder
                    </button>
                </form>
            </div>
        </div>

        <!-- Harita -->
        <div class="map-container">
            <i class="fas fa-map-marked-alt" style="margin-right: 12px;"></i>
            Harita buraya eklenecek
        </div>
    </div>

<?php include 'include/moduller/footer-simple.php'; ?>
