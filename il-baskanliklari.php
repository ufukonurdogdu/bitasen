<?php
$pageTitle = 'İl Başkanlıkları';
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
            <span class="breadcrumb-item">
                <a href="kurumsal.php">Kurumsal</a>
                <i class="fas fa-chevron-right" style="font-size: 12px;"></i>
            </span>
            <span class="breadcrumb-item active">İl Başkanlıkları</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="page-title">İl Başkanlıkları</h1>
        <p class="page-subtitle">BiTaSen'in tüm il başkanlıkları ve iletişim bilgileri.</p>

        <div class="page-content">
            <table class="province-table">
                <thead>
                    <tr>
                        <th>İl</th>
                        <th>Başkan</th>
                        <th>Telefon</th>
                        <th>E-mail</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="province-name">İstanbul</td>
                        <td>Murat Demir</td>
                        <td><a href="tel:+902123114242">+90 212 311 4242</a></td>
                        <td><a href="mailto:istanbul@bitasen.org.tr">istanbul@bitasen.org.tr</a></td>
                    </tr>
                    <tr>
                        <td class="province-name">Ankara</td>
                        <td>Şule Özkan</td>
                        <td><a href="tel:+903125559988">+90 312 555 9988</a></td>
                        <td><a href="mailto:ankara@bitasen.org.tr">ankara@bitasen.org.tr</a></td>
                    </tr>
                    <tr>
                        <td class="province-name">İzmir</td>
                        <td>Fatih Eroğlu</td>
                        <td><a href="tel:+902324455566">+90 232 444 5566</a></td>
                        <td><a href="mailto:izmir@bitasen.org.tr">izmir@bitasen.org.tr</a></td>
                    </tr>
                    <tr>
                        <td class="province-name">Bursa</td>
                        <td>Ayşe Şimşek</td>
                        <td><a href="tel:+902244445555">+90 224 444 5555</a></td>
                        <td><a href="mailto:bursa@bitasen.org.tr">bursa@bitasen.org.tr</a></td>
                    </tr>
                    <tr>
                        <td class="province-name">Antalya</td>
                        <td>Kemal Çalışkan</td>
                        <td><a href="tel:+902423334455">+90 242 333 4455</a></td>
                        <td><a href="mailto:antalya@bitasen.org.tr">antalya@bitasen.org.tr</a></td>
                    </tr>
                    <tr>
                        <td class="province-name">Gaziantep</td>
                        <td>Zeynep Yalçın</td>
                        <td><a href="tel:+903423336677">+90 342 333 6677</a></td>
                        <td><a href="mailto:gaziantep@bitasen.org.tr">gaziantep@bitasen.org.tr</a></td>
                    </tr>
                    <tr>
                        <td class="province-name">Adana</td>
                        <td>İbrahim Taş</td>
                        <td><a href="tel:+903225557788">+90 322 555 7788</a></td>
                        <td><a href="mailto:adana@bitasen.org.tr">adana@bitasen.org.tr</a></td>
                    </tr>
                    <tr>
                        <td class="province-name">Konya</td>
                        <td>Fatma Yıldırım</td>
                        <td><a href="tel:+903324441111">+90 332 444 1111</a></td>
                        <td><a href="mailto:konya@bitasen.org.tr">konya@bitasen.org.tr</a></td>
                    </tr>
                    <tr>
                        <td class="province-name">Kayseri</td>
                        <td>Hüseyin Kara</td>
                        <td><a href="tel:+903525554444">+90 352 555 4444</a></td>
                        <td><a href="mailto:kayseri@bitasen.org.tr">kayseri@bitasen.org.tr</a></td>
                    </tr>
                    <tr>
                        <td class="province-name">Trabzon</td>
                        <td>Suna Çetin</td>
                        <td><a href="tel:+904623228899">+90 462 322 8899</a></td>
                        <td><a href="mailto:trabzon@bitasen.org.tr">trabzon@bitasen.org.tr</a></td>
                    </tr>
                    <tr>
                        <td class="province-name">Samsun</td>
                        <td>Mehmet Aydın</td>
                        <td><a href="tel:+903625556677">+90 362 555 6677</a></td>
                        <td><a href="mailto:samsun@bitasen.org.tr">samsun@bitasen.org.tr</a></td>
                    </tr>
                    <tr>
                        <td class="province-name">Erzurum</td>
                        <td>Hakan Yılmaz</td>
                        <td><a href="tel:+904422334455">+90 442 233 4455</a></td>
                        <td><a href="mailto:erzurum@bitasen.org.tr">erzurum@bitasen.org.tr</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

<?php include 'include/moduller/footer-simple.php'; ?>
