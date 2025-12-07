<?php
$pageTitle = 'Foto Galeri';
include 'include/moduller/header.php';
include 'include/menu/menu.php';
?>

    <style>
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }
        .gallery-item {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .gallery-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }
        .gallery-image {
            width: 100%;
            height: 220px;
            background: linear-gradient(135deg, #1a472a 0%, #0d2818 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 60px;
        }
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 20px;
            color: white;
        }
        .gallery-title {
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 4px;
        }
        .gallery-date {
            font-size: 12px;
            opacity: 0.8;
        }
    </style>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="max-w-7xl mx-auto px-4">
            <span class="breadcrumb-item">
                <a href="index.php">Anasayfa</a>
                <i class="fas fa-chevron-right" style="font-size: 12px;"></i>
            </span>
            <span class="breadcrumb-item active">Foto Galeri</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="page-title">Foto Galeri</h1>
        <p class="page-subtitle">BiTaSen'in etkinlik, eylem ve toplantılarından fotoğraflar.</p>

        <div class="gallery-grid">
            <div class="gallery-item">
                <div class="gallery-image">
                    <i class="fas fa-images"></i>
                </div>
                <div class="gallery-overlay">
                    <div class="gallery-title">2025 Genel Kurul Toplantısı</div>
                    <div class="gallery-date">15 Ekim 2025 • 24 Fotoğraf</div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="gallery-image">
                    <i class="fas fa-images"></i>
                </div>
                <div class="gallery-overlay">
                    <div class="gallery-title">Ankara Mitingi</div>
                    <div class="gallery-date">10 Ekim 2025 • 48 Fotoğraf</div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="gallery-image">
                    <i class="fas fa-images"></i>
                </div>
                <div class="gallery-overlay">
                    <div class="gallery-title">Eğitim Semineri</div>
                    <div class="gallery-date">05 Ekim 2025 • 16 Fotoğraf</div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="gallery-image">
                    <i class="fas fa-images"></i>
                </div>
                <div class="gallery-overlay">
                    <div class="gallery-title">1 Mayıs Kutlamaları</div>
                    <div class="gallery-date">01 Mayıs 2025 • 64 Fotoğraf</div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="gallery-image">
                    <i class="fas fa-images"></i>
                </div>
                <div class="gallery-overlay">
                    <div class="gallery-title">Bölge Toplantısı - İstanbul</div>
                    <div class="gallery-date">20 Nisan 2025 • 32 Fotoğraf</div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="gallery-image">
                    <i class="fas fa-images"></i>
                </div>
                <div class="gallery-overlay">
                    <div class="gallery-title">Yeni Merkez Açılışı</div>
                    <div class="gallery-date">15 Mart 2025 • 28 Fotoğraf</div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="gallery-image">
                    <i class="fas fa-images"></i>
                </div>
                <div class="gallery-overlay">
                    <div class="gallery-title">Sosyal Etkinlik</div>
                    <div class="gallery-date">01 Mart 2025 • 40 Fotoğraf</div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="gallery-image">
                    <i class="fas fa-images"></i>
                </div>
                <div class="gallery-overlay">
                    <div class="gallery-title">Yıl Sonu Değerlendirmesi 2024</div>
                    <div class="gallery-date">28 Aralık 2024 • 36 Fotoğraf</div>
                </div>
            </div>
        </div>
    </div>

<?php include 'include/moduller/footer-simple.php'; ?>
