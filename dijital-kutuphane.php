<?php
$pageTitle = 'Dijital Kütüphane';
include 'include/moduller/header.php';
include 'include/menu/menu.php';
?>

    <style>
        .library-filters {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 10px 20px;
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-weight: 600;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .filter-btn:hover, .filter-btn.active {
            background: linear-gradient(135deg, #1a472a 0%, #0d2818 100%);
            color: white;
            border-color: #1a472a;
        }
        .document-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .document-item {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
        }
        .document-item:hover {
            transform: translateX(8px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        .document-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #1a472a 0%, #0d2818 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            flex-shrink: 0;
        }
        .document-icon.pdf { background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); }
        .document-icon.doc { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); }
        .document-icon.xls { background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); }
        .document-info {
            flex: 1;
        }
        .document-title {
            font-weight: 700;
            color: #1a472a;
            margin-bottom: 4px;
            font-size: 16px;
        }
        .document-meta {
            font-size: 12px;
            color: #9ca3af;
            display: flex;
            gap: 16px;
        }
        .document-meta span {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .document-download {
            padding: 10px 20px;
            background: linear-gradient(135deg, #1a472a 0%, #0d2818 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .document-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(26, 71, 42, 0.3);
        }
    </style>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="max-w-7xl mx-auto px-4">
            <span class="breadcrumb-item">
                <a href="index.php">Anasayfa</a>
                <i class="fas fa-chevron-right" style="font-size: 12px;"></i>
            </span>
            <span class="breadcrumb-item active">Dijital Kütüphane</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="page-title">Dijital Kütüphane</h1>
        <p class="page-subtitle">Raporlar, bildiriler, akademik çalışmalar ve daha fazlasına erişin.</p>

        <!-- Filtreler -->
        <div class="library-filters">
            <button class="filter-btn active">Tümü</button>
            <button class="filter-btn">Raporlar</button>
            <button class="filter-btn">Bildiriler</button>
            <button class="filter-btn">Akademik</button>
            <button class="filter-btn">Yasal Metinler</button>
            <button class="filter-btn">Formlar</button>
        </div>

        <!-- Doküman Listesi -->
        <div class="document-list">
            <div class="document-item">
                <div class="document-icon pdf">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="document-info">
                    <div class="document-title">2024 Yılı Faaliyet Raporu</div>
                    <div class="document-meta">
                        <span><i class="fas fa-calendar"></i> 15 Ocak 2025</span>
                        <span><i class="fas fa-file"></i> PDF, 2.4 MB</span>
                        <span><i class="fas fa-download"></i> 1,245 indirme</span>
                    </div>
                </div>
                <a href="#" class="document-download">
                    <i class="fas fa-download"></i> İndir
                </a>
            </div>

            <div class="document-item">
                <div class="document-icon doc">
                    <i class="fas fa-file-word"></i>
                </div>
                <div class="document-info">
                    <div class="document-title">Toplu Sözleşme Metni 2024-2026</div>
                    <div class="document-meta">
                        <span><i class="fas fa-calendar"></i> 10 Aralık 2024</span>
                        <span><i class="fas fa-file"></i> DOCX, 856 KB</span>
                        <span><i class="fas fa-download"></i> 3,521 indirme</span>
                    </div>
                </div>
                <a href="#" class="document-download">
                    <i class="fas fa-download"></i> İndir
                </a>
            </div>

            <div class="document-item">
                <div class="document-icon pdf">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="document-info">
                    <div class="document-title">Bireysel Taşıyıcı Hakları Araştırması</div>
                    <div class="document-meta">
                        <span><i class="fas fa-calendar"></i> 05 Kasım 2024</span>
                        <span><i class="fas fa-file"></i> PDF, 4.1 MB</span>
                        <span><i class="fas fa-download"></i> 892 indirme</span>
                    </div>
                </div>
                <a href="#" class="document-download">
                    <i class="fas fa-download"></i> İndir
                </a>
            </div>

            <div class="document-item">
                <div class="document-icon xls">
                    <i class="fas fa-file-excel"></i>
                </div>
                <div class="document-info">
                    <div class="document-title">Üye İstatistikleri 2024</div>
                    <div class="document-meta">
                        <span><i class="fas fa-calendar"></i> 01 Kasım 2024</span>
                        <span><i class="fas fa-file"></i> XLSX, 245 KB</span>
                        <span><i class="fas fa-download"></i> 567 indirme</span>
                    </div>
                </div>
                <a href="#" class="document-download">
                    <i class="fas fa-download"></i> İndir
                </a>
            </div>

            <div class="document-item">
                <div class="document-icon pdf">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="document-info">
                    <div class="document-title">Sendika Tüzüğü</div>
                    <div class="document-meta">
                        <span><i class="fas fa-calendar"></i> 20 Ekim 2024</span>
                        <span><i class="fas fa-file"></i> PDF, 1.2 MB</span>
                        <span><i class="fas fa-download"></i> 2,134 indirme</span>
                    </div>
                </div>
                <a href="#" class="document-download">
                    <i class="fas fa-download"></i> İndir
                </a>
            </div>

            <div class="document-item">
                <div class="document-icon doc">
                    <i class="fas fa-file-word"></i>
                </div>
                <div class="document-info">
                    <div class="document-title">Üyelik Başvuru Formu</div>
                    <div class="document-meta">
                        <span><i class="fas fa-calendar"></i> 15 Ekim 2024</span>
                        <span><i class="fas fa-file"></i> DOCX, 125 KB</span>
                        <span><i class="fas fa-download"></i> 4,567 indirme</span>
                    </div>
                </div>
                <a href="#" class="document-download">
                    <i class="fas fa-download"></i> İndir
                </a>
            </div>

            <div class="document-item">
                <div class="document-icon pdf">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="document-info">
                    <div class="document-title">İş Sağlığı ve Güvenliği Yönetmeliği</div>
                    <div class="document-meta">
                        <span><i class="fas fa-calendar"></i> 10 Eylül 2024</span>
                        <span><i class="fas fa-file"></i> PDF, 890 KB</span>
                        <span><i class="fas fa-download"></i> 1,789 indirme</span>
                    </div>
                </div>
                <a href="#" class="document-download">
                    <i class="fas fa-download"></i> İndir
                </a>
            </div>

            <div class="document-item">
                <div class="document-icon pdf">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="document-info">
                    <div class="document-title">Akademik Bildiri: Sendikacılık ve Dijital Dönüşüm</div>
                    <div class="document-meta">
                        <span><i class="fas fa-calendar"></i> 01 Eylül 2024</span>
                        <span><i class="fas fa-file"></i> PDF, 3.2 MB</span>
                        <span><i class="fas fa-download"></i> 456 indirme</span>
                    </div>
                </div>
                <a href="#" class="document-download">
                    <i class="fas fa-download"></i> İndir
                </a>
            </div>
        </div>
    </div>

<?php include 'include/moduller/footer-simple.php'; ?>
