<?php
$pageTitle = 'Yayınlarımız';
include 'include/moduller/header.php';
include 'include/menu/menu.php';
?>

    <style>
        .publication-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .publication-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(26, 71, 42, 0.15);
        }
        .publication-cover {
            height: 280px;
            background: linear-gradient(135deg, #1a472a 0%, #0d2818 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 80px;
        }
        .publication-content {
            padding: 24px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .publication-category {
            display: inline-block;
            background: rgba(26, 71, 42, 0.1);
            color: #1a472a;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 12px;
        }
        .publication-title {
            font-size: 18px;
            font-weight: 700;
            color: #1a472a;
            margin-bottom: 8px;
        }
        .publication-desc {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
            flex: 1;
        }
        .publication-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
        }
        .publication-date {
            font-size: 12px;
            color: #9ca3af;
        }
        .publication-download {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #1a472a;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: gap 0.3s ease;
        }
        .publication-download:hover {
            gap: 10px;
        }
    </style>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="max-w-7xl mx-auto px-4">
            <span class="breadcrumb-item">
                <a href="index.php">Anasayfa</a>
                <i class="fas fa-chevron-right" style="font-size: 12px;"></i>
            </span>
            <span class="breadcrumb-item active">Yayınlarımız</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="page-title">Yayınlarımız</h1>
        <p class="page-subtitle">BiTaSen'in yayınladığı kitaplar, broşürler ve diğer yayınlara buradan ulaşabilirsiniz.</p>

        <div class="corporate-grid" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
            <div class="publication-card">
                <div class="publication-cover">
                    <i class="fas fa-book"></i>
                </div>
                <div class="publication-content">
                    <span class="publication-category">Kitap</span>
                    <h3 class="publication-title">Bireysel Taşıyıcı Hakları Rehberi</h3>
                    <p class="publication-desc">Bireysel taşıyıcıların tüm yasal haklarını anlatan kapsamlı rehber.</p>
                    <div class="publication-meta">
                        <span class="publication-date">2025</span>
                        <a href="#" class="publication-download">
                            <i class="fas fa-download"></i> İndir
                        </a>
                    </div>
                </div>
            </div>

            <div class="publication-card">
                <div class="publication-cover">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="publication-content">
                    <span class="publication-category">Broşür</span>
                    <h3 class="publication-title">Sendika Üyelik Kılavuzu</h3>
                    <p class="publication-desc">Sendikaya üyelik süreçleri ve avantajları hakkında bilgilendirme.</p>
                    <div class="publication-meta">
                        <span class="publication-date">2024</span>
                        <a href="#" class="publication-download">
                            <i class="fas fa-download"></i> İndir
                        </a>
                    </div>
                </div>
            </div>

            <div class="publication-card">
                <div class="publication-cover">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="publication-content">
                    <span class="publication-category">Dergi</span>
                    <h3 class="publication-title">BiTaSen Bülten - Ekim 2025</h3>
                    <p class="publication-desc">Aylık sendika bülteni, haberler ve duyurular.</p>
                    <div class="publication-meta">
                        <span class="publication-date">Ekim 2025</span>
                        <a href="#" class="publication-download">
                            <i class="fas fa-download"></i> İndir
                        </a>
                    </div>
                </div>
            </div>

            <div class="publication-card">
                <div class="publication-cover">
                    <i class="fas fa-book"></i>
                </div>
                <div class="publication-content">
                    <span class="publication-category">Kitap</span>
                    <h3 class="publication-title">Sosyal Güvenlik El Kitabı</h3>
                    <p class="publication-desc">Sosyal güvenlik hakları ve başvuru süreçleri hakkında detaylı bilgi.</p>
                    <div class="publication-meta">
                        <span class="publication-date">2024</span>
                        <a href="#" class="publication-download">
                            <i class="fas fa-download"></i> İndir
                        </a>
                    </div>
                </div>
            </div>

            <div class="publication-card">
                <div class="publication-cover">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="publication-content">
                    <span class="publication-category">Rapor</span>
                    <h3 class="publication-title">2024 Faaliyet Raporu</h3>
                    <p class="publication-desc">BiTaSen'in 2024 yılı faaliyetleri ve mali durumu.</p>
                    <div class="publication-meta">
                        <span class="publication-date">2024</span>
                        <a href="#" class="publication-download">
                            <i class="fas fa-download"></i> İndir
                        </a>
                    </div>
                </div>
            </div>

            <div class="publication-card">
                <div class="publication-cover">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="publication-content">
                    <span class="publication-category">Broşür</span>
                    <h3 class="publication-title">İş Güvenliği Rehberi</h3>
                    <p class="publication-desc">Taşıyıcılar için iş güvenliği kuralları ve önlemler.</p>
                    <div class="publication-meta">
                        <span class="publication-date">2023</span>
                        <a href="#" class="publication-download">
                            <i class="fas fa-download"></i> İndir
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include 'include/moduller/footer-simple.php'; ?>
