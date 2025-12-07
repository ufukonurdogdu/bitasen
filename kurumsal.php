<?php
$pageTitle = 'Kurumsal';
include 'include/moduller/header.php';
include 'include/menu/menu.php';
?>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="breadcrumb-container">
            <span class="breadcrumb-item">
                <a href="index.php">Anasayfa</a>
                <i class="fas fa-chevron-right"></i>
            </span>
            <span class="breadcrumb-item active">Kurumsal</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Kurumsal Yapı</h1>
            <p class="page-subtitle">BiTaSen'in kurumsal yapısı hakkında bilgi edinin. Yönetim kurulu, denetim kurulu ve diğer önemli birimlerimiz.</p>
        </div>

        <!-- Corporate Cards -->
        <div class="corporate-grid">
            <a href="yonetim-kurulu.php" class="corporate-card">
                <div class="corporate-card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="corporate-card-content">
                    <h3 class="corporate-card-title">Yönetim Kurulu</h3>
                    <p class="corporate-card-description">BiTaSen'in yönetim kurulu üyeleri ve görevleri hakkında bilgi alın.</p>
                    <span class="corporate-card-link">
                        Detayları Gör
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>

            <a href="denetim-kurulu.php" class="corporate-card">
                <div class="corporate-card-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="corporate-card-content">
                    <h3 class="corporate-card-title">Denetim Kurulu</h3>
                    <p class="corporate-card-description">Denetim kurulu üyeleri ve sorumluluklarını öğrenin.</p>
                    <span class="corporate-card-link">
                        Detayları Gör
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>

            <a href="disiplin-kurulu.php" class="corporate-card">
                <div class="corporate-card-icon">
                    <i class="fas fa-gavel"></i>
                </div>
                <div class="corporate-card-content">
                    <h3 class="corporate-card-title">Disiplin Kurulu</h3>
                    <p class="corporate-card-description">Disiplin kurulu hakkında bilgi ve görevleri öğrenin.</p>
                    <span class="corporate-card-link">
                        Detayları Gör
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>

            <a href="bolge-baskanliklari.php" class="corporate-card">
                <div class="corporate-card-icon">
                    <i class="fas fa-map"></i>
                </div>
                <div class="corporate-card-content">
                    <h3 class="corporate-card-title">Bölge Başkanlıkları</h3>
                    <p class="corporate-card-description">Ülke çapında bölge başkanlıklarımız hakkında bilgi edinin.</p>
                    <span class="corporate-card-link">
                        Detayları Gör
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>

            <a href="il-baskanliklari.php" class="corporate-card">
                <div class="corporate-card-icon">
                    <i class="fas fa-city"></i>
                </div>
                <div class="corporate-card-content">
                    <h3 class="corporate-card-title">İl Başkanlıkları</h3>
                    <p class="corporate-card-description">Tüm il başkanlıklarımızı ve iletişim bilgilerini bulun.</p>
                    <span class="corporate-card-link">
                        Detayları Gör
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>

            <a href="istek-sikayet-oneri.php" class="corporate-card">
                <div class="corporate-card-icon">
                    <i class="fas fa-comment-dots"></i>
                </div>
                <div class="corporate-card-content">
                    <h3 class="corporate-card-title">İstek, Şikayet, Öneri</h3>
                    <p class="corporate-card-description">Bize ulaşın. İstek, şikayet ve önerilerinizi bize iletin.</p>
                    <span class="corporate-card-link">
                        Detayları Gör
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>
        </div>
    </div>

<?php include 'include/moduller/footer-simple.php'; ?>
