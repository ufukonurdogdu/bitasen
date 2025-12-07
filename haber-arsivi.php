<?php
$pageTitle = 'Haber Arşivi';
include 'include/moduller/header.php';
include 'include/menu/menu.php';
?>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="max-w-7xl mx-auto px-4">
            <span class="breadcrumb-item">
                <a href="index.php">Anasayfa</a>
                <i class="fas fa-chevron-right" style="font-size: 12px;"></i>
            </span>
            <span class="breadcrumb-item active">Haber Arşivi</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="page-title">Haber Arşivi</h1>
        <p class="page-subtitle">BiTaSen'in tüm haberleri, duyuruları ve basın açıklamalarına bu sayfadan ulaşabilirsiniz.</p>

        <!-- Filtre -->
        <div style="margin: 30px 0;">
            <div class="tabs-container">
                <button class="tab-btn active" onclick="filterArchive('all')">Tümü</button>
                <button class="tab-btn" onclick="filterArchive('haberler')">Haberler</button>
                <button class="tab-btn" onclick="filterArchive('duyuru')">Duyurular</button>
                <button class="tab-btn" onclick="filterArchive('basin')">Basın Açıklamaları</button>
            </div>
        </div>

        <!-- Haberler Grid -->
        <div class="corporate-grid" id="newsArchive">
            <div class="corporate-card" data-category="haberler">
                <div class="corporate-card-icon" style="height: 120px;">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="corporate-card-content">
                    <span style="color: #1a472a; font-size: 12px; font-weight: 700;">HABERLER • 15 Ekim 2025</span>
                    <h3 class="corporate-card-title">Bireysel Taşıyıcılar İçin Yeni Haklar</h3>
                    <p class="corporate-card-description">BiTaSen'in uzun süredir mücadelesini verdiği haklar nihayet yasalaştı.</p>
                    <span class="corporate-card-link">Devamını Oku <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>

            <div class="corporate-card" data-category="duyuru">
                <div class="corporate-card-icon" style="height: 120px;">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="corporate-card-content">
                    <span style="color: #1a472a; font-size: 12px; font-weight: 700;">DUYURU • 10 Ekim 2025</span>
                    <h3 class="corporate-card-title">Genel Kurul Toplantısı</h3>
                    <p class="corporate-card-description">25 Ekim 2025 tarihinde gerçekleşecek genel kurul toplantısına davetlisiniz.</p>
                    <span class="corporate-card-link">Devamını Oku <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>

            <div class="corporate-card" data-category="basin">
                <div class="corporate-card-icon" style="height: 120px;">
                    <i class="fas fa-microphone"></i>
                </div>
                <div class="corporate-card-content">
                    <span style="color: #1a472a; font-size: 12px; font-weight: 700;">BASIN • 08 Ekim 2025</span>
                    <h3 class="corporate-card-title">Basın Açıklaması: Adil Ücret</h3>
                    <p class="corporate-card-description">Bireysel taşıyıcıların adil ücret talepleri konusunda basın açıklaması yapıldı.</p>
                    <span class="corporate-card-link">Devamını Oku <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>

            <div class="corporate-card" data-category="haberler">
                <div class="corporate-card-icon" style="height: 120px;">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="corporate-card-content">
                    <span style="color: #1a472a; font-size: 12px; font-weight: 700;">HABERLER • 05 Ekim 2025</span>
                    <h3 class="corporate-card-title">Eğitim Programları Başlıyor</h3>
                    <p class="corporate-card-description">Üyelerimiz için yeni eğitim programları açılıyor. Detaylar için okuyun.</p>
                    <span class="corporate-card-link">Devamını Oku <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>

            <div class="corporate-card" data-category="duyuru">
                <div class="corporate-card-icon" style="height: 120px;">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="corporate-card-content">
                    <span style="color: #1a472a; font-size: 12px; font-weight: 700;">DUYURU • 01 Ekim 2025</span>
                    <h3 class="corporate-card-title">Üyelik Aidatları Hakkında</h3>
                    <p class="corporate-card-description">2025 yılı üyelik aidatları ve ödeme koşulları hakkında bilgilendirme.</p>
                    <span class="corporate-card-link">Devamını Oku <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>

            <div class="corporate-card" data-category="basin">
                <div class="corporate-card-icon" style="height: 120px;">
                    <i class="fas fa-microphone"></i>
                </div>
                <div class="corporate-card-content">
                    <span style="color: #1a472a; font-size: 12px; font-weight: 700;">BASIN • 28 Eylül 2025</span>
                    <h3 class="corporate-card-title">Sosyal Güvenlik Açıklaması</h3>
                    <p class="corporate-card-description">Sosyal güvenlik hakları konusunda önemli basın açıklaması yapıldı.</p>
                    <span class="corporate-card-link">Devamını Oku <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterArchive(category) {
            const cards = document.querySelectorAll('#newsArchive .corporate-card');
            const tabs = document.querySelectorAll('.tab-btn');
            
            tabs.forEach(tab => tab.classList.remove('active'));
            event.target.classList.add('active');
            
            cards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>

<?php include 'include/moduller/footer-simple.php'; ?>
