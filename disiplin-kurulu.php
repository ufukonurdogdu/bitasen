<?php
$pageTitle = 'Disiplin Kurulu';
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
            <span class="breadcrumb-item">
                <a href="kurumsal.php">Kurumsal</a>
                <i class="fas fa-chevron-right"></i>
            </span>
            <span class="breadcrumb-item active">Disiplin Kurulu</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Disiplin Kurulu</h1>
            <p class="page-subtitle">Disiplin kurulu hakkında bilgi ve görevleri öğrenin.</p>
        </div>

        <div class="team-grid">
            <div class="team-card">
                <div class="team-card-image">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="team-card-content">
                    <h3 class="team-card-name">Ali Rıza Korkmaz</h3>
                    <span class="team-card-position">Başkan</span>
                    <p class="team-card-bio">Hukuk danışmanı. 20 yıllık iş hukuku ve sendika hukuku tecrübesi.</p>
                </div>
            </div>

            <div class="team-card">
                <div class="team-card-image">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="team-card-content">
                    <h3 class="team-card-name">Sevgi Aksoy</h3>
                    <span class="team-card-position">Kurul Üyesi</span>
                    <p class="team-card-bio">İnsan kaynakları uzmanı. Çatışma çözümü ve arabuluculuk sertifikalı.</p>
                </div>
            </div>

            <div class="team-card">
                <div class="team-card-image">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="team-card-content">
                    <h3 class="team-card-name">Kemal Erdoğan</h3>
                    <span class="team-card-position">Kurul Üyesi</span>
                    <p class="team-card-bio">Emekli hakim. Adalet ve tarafsızlık ilkeleriyle hareket eden deneyimli yönetici.</p>
                </div>
            </div>
        </div>

        <div class="page-content">
            <h2>Disiplin Kurulu Nedir?</h2>
            <p>
                BiTaSen'in Disiplin Kurulu, sendika tüzüğüne aykırı davranışları inceleyen ve gerekli yaptırımları 
                uygulayan bağımsız bir organdır. Kurul, üyeler arasında adalet ve düzeni sağlamak için çalışır.
            </p>

            <h2>Görevleri</h2>
            <ul>
                <li>Tüzük ihlallerini incelemek ve karara bağlamak</li>
                <li>Üyeler arasındaki anlaşmazlıkları çözmek</li>
                <li>Disiplin cezaları vermek</li>
                <li>İtiraz başvurularını değerlendirmek</li>
                <li>Adil ve tarafsız kararlar almak</li>
                <li>Genel kurula disiplin raporları sunmak</li>
            </ul>
        </div>
    </div>

<?php include 'include/moduller/footer-simple.php'; ?>
