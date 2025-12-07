<?php
$pageTitle = 'Denetim Kurulu';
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
            <span class="breadcrumb-item active">Denetim Kurulu</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Denetim Kurulu</h1>
            <p class="page-subtitle">Denetim kurulu üyeleri ve sorumluluklarını öğrenin.</p>
        </div>

        <div class="team-grid">
            <div class="team-card">
                <div class="team-card-image">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="team-card-content">
                    <h3 class="team-card-name">Süreyya Göçer</h3>
                    <span class="team-card-position">Başkan</span>
                    <p class="team-card-bio">Mali denetim ve muhasebe konularında 25 yıllık deneyim. Bağımsız denetçi.</p>
                </div>
            </div>

            <div class="team-card">
                <div class="team-card-image">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="team-card-content">
                    <h3 class="team-card-name">Nurcan Yıldız</h3>
                    <span class="team-card-position">Kurul Üyesi</span>
                    <p class="team-card-bio">Finansal muhasebe uzmanı. 15 yıl iş deneyimi ve denetim tecrübesi.</p>
                </div>
            </div>

            <div class="team-card">
                <div class="team-card-image">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="team-card-content">
                    <h3 class="team-card-name">Hikmet Kaya</h3>
                    <span class="team-card-position">Kurul Üyesi</span>
                    <p class="team-card-bio">Yönetim denetimi ve iç kontrol sistemleri konusunda uzman.</p>
                </div>
            </div>
        </div>

        <div class="page-content">
            <h2>Denetim Kurulu Nedir?</h2>
            <p>
                BiTaSen'in Denetim Kurulu, sendikanın finansal ve yönetimsel işleyişini denetleyen bağımsız bir organdır. 
                Denetim kurulu üyeleri genel kurul tarafından seçilir ve sendikanın kaynaklarının düzgün kullanıldığını gözetler.
            </p>

            <h2>Görevleri</h2>
            <ul>
                <li>Sendikanın mali işlemlerini denetlemek ve raporlamak</li>
                <li>Bütçe ve hesapları incelemek</li>
                <li>Mali konularda genel kurulu bilgilendirmek</li>
                <li>Sendikanın varlıklarının korunmasını kontrol etmek</li>
                <li>Yönetim kurulunun kararlarının yasal olup olmadığını denetlemek</li>
                <li>Üyeler tarafından yapılan başvuruları incelemek</li>
            </ul>

            <h2>Denetim Süreci</h2>
            <p>
                Denetim Kurulu, yılda dört dönem olmak üzre düzenli incelemeler yapar. Her inceleme sonunda ayrıntılı 
                raporlar hazırlanır ve gerekli hallerde genel kurula sunulur.
            </p>
        </div>
    </div>

<?php include 'include/moduller/footer-simple.php'; ?>
