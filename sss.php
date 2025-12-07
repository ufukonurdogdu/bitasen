<?php $pageTitle = 'Sıkça Sorulan Sorular'; ?>
<?php include 'include/moduller/header.php'; ?>
<?php include 'include/menu/menu.php'; ?>

<main class="max-w-7xl mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <div class="breadcrumb mb-6">
        <span class="breadcrumb-item">
            <a href="index.php"><i class="fas fa-home"></i> Anasayfa</a>
        </span>
        <span class="breadcrumb-item">
            <i class="fas fa-chevron-right mx-2"></i>
        </span>
        <span class="breadcrumb-item active">Sıkça Sorulan Sorular</span>
    </div>

    <!-- Page Header -->
    <div class="text-center mb-12">
        <h1 class="page-title">Sıkça Sorulan Sorular</h1>
        <p class="page-subtitle">Merak ettiğiniz konularda size yardımcı olalım</p>
    </div>

    <!-- SSS Kategorileri -->
    <div class="faq-categories">
        <button class="faq-category active" data-category="all">
            <i class="fas fa-th-large"></i>
            Tümü
        </button>
        <button class="faq-category" data-category="uyelik">
            <i class="fas fa-id-card"></i>
            Üyelik
        </button>
        <button class="faq-category" data-category="haklar">
            <i class="fas fa-balance-scale"></i>
            Haklar
        </button>
        <button class="faq-category" data-category="aidat">
            <i class="fas fa-money-bill-wave"></i>
            Aidat
        </button>
        <button class="faq-category" data-category="etkinlik">
            <i class="fas fa-calendar-alt"></i>
            Etkinlikler
        </button>
    </div>

    <!-- Arama -->
    <div class="faq-search">
        <i class="fas fa-search"></i>
        <input type="text" id="faqSearch" placeholder="Sorularda ara...">
    </div>

    <!-- SSS Listesi -->
    <div class="faq-container">
        
        <!-- Üyelik Soruları -->
        <div class="faq-item" data-category="uyelik">
            <button class="faq-question">
                <span>Sendikaya nasıl üye olabilirim?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Sendikamıza üye olmak için aşağıdaki yöntemlerden birini kullanabilirsiniz:</p>
                <ul>
                    <li><strong>Online Başvuru:</strong> Web sitemizden "Üye Ol" butonuna tıklayarak online başvuru formunu doldurabilirsiniz.</li>
                    <li><strong>Şahsen Başvuru:</strong> Genel merkezimize veya size en yakın il/bölge başkanlığımıza gelerek başvurabilirsiniz.</li>
                    <li><strong>Belge Gereksinimi:</strong> Kimlik fotokopisi, vesikalık fotoğraf ve iletişim bilgileriniz yeterlidir.</li>
                </ul>
                <p>Başvurunuz değerlendirildikten sonra 3-5 iş günü içinde tarafınıza bilgi verilecektir.</p>
            </div>
        </div>

        <div class="faq-item" data-category="uyelik">
            <button class="faq-question">
                <span>Üyelikten ayrılmak istersem ne yapmalıyım?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Üyelikten ayrılmak için:</p>
                <ul>
                    <li>Yazılı bir dilekçe ile genel merkeze başvurmanız gerekmektedir.</li>
                    <li>Dilekçenizde ayrılma nedeninizi belirtmeniz rica olunur.</li>
                    <li>İşlem 15 iş günü içinde tamamlanır.</li>
                </ul>
                <p><strong>Not:</strong> Toplu sözleşme döneminde üyelikten ayrılma işlemi yapılamamaktadır.</p>
            </div>
        </div>

        <div class="faq-item" data-category="uyelik">
            <button class="faq-question">
                <span>Üye kimliğimi kaybettim, ne yapmalıyım?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Üye kimliğinizi kaybettiğinizde:</p>
                <ul>
                    <li>En yakın il başkanlığına veya genel merkeze başvurun</li>
                    <li>Kimlik fotokopiniz ve 1 adet vesikalık fotoğraf getirin</li>
                    <li>Yeni kimliğiniz 5 iş günü içinde hazırlanır</li>
                </ul>
            </div>
        </div>

        <!-- Haklar Soruları -->
        <div class="faq-item" data-category="haklar">
            <button class="faq-question">
                <span>Sendika üyeliğimin bana sağladığı haklar nelerdir?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Sendika üyeliği size aşağıdaki hakları sağlar:</p>
                <ul>
                    <li><strong>Hukuki Destek:</strong> İş hukuku konularında ücretsiz avukat desteği</li>
                    <li><strong>Toplu Sözleşme:</strong> İşveren ile yapılan toplu sözleşmelerden yararlanma</li>
                    <li><strong>Eğitim:</strong> Mesleki gelişim eğitimlerine katılım</li>
                    <li><strong>Sosyal Yardım:</strong> Evlenme, doğum, ölüm yardımları</li>
                    <li><strong>Sağlık:</strong> Anlaşmalı sağlık kurumlarında indirim</li>
                    <li><strong>Dinlenme Tesisleri:</strong> Sendika tesislerinden indirimli yararlanma</li>
                </ul>
            </div>
        </div>

        <div class="faq-item" data-category="haklar">
            <button class="faq-question">
                <span>İşten çıkarıldığımda sendika bana nasıl yardımcı olur?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>İşten çıkarılma durumunda sendikamız:</p>
                <ul>
                    <li>Hukuki sürecinizi ücretsiz takip eder</li>
                    <li>İşe iade davası açmanızda destek olur</li>
                    <li>Kıdem ve ihbar tazminatınızın hesaplanmasında yardımcı olur</li>
                    <li>İşsizlik maaşı başvurunuzda rehberlik eder</li>
                </ul>
            </div>
        </div>

        <div class="faq-item" data-category="haklar">
            <button class="faq-question">
                <span>Toplu sözleşme nedir ve beni nasıl etkiler?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Toplu sözleşme, sendika ile işveren arasında yapılan ve çalışma koşullarını belirleyen anlaşmadır.</p>
                <p>Size sağladığı faydalar:</p>
                <ul>
                    <li>Daha yüksek maaş artışları</li>
                    <li>Ek izin hakları</li>
                    <li>İyileştirilmiş çalışma koşulları</li>
                    <li>Ek sosyal haklar ve yardımlar</li>
                </ul>
            </div>
        </div>

        <!-- Aidat Soruları -->
        <div class="faq-item" data-category="aidat">
            <button class="faq-question">
                <span>Sendika aidatı ne kadar ve nasıl ödenir?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p><strong>Aidat Tutarı:</strong> Brüt maaşınızın %1,5'i oranındadır.</p>
                <p><strong>Ödeme Yöntemi:</strong></p>
                <ul>
                    <li>Maaşınızdan otomatik olarak kesilir</li>
                    <li>İşveren tarafından sendikaya aktarılır</li>
                    <li>Her ay düzenli olarak tahsil edilir</li>
                </ul>
                <p><strong>Örnek:</strong> 30.000 TL brüt maaş için aylık aidat: 450 TL</p>
            </div>
        </div>

        <div class="faq-item" data-category="aidat">
            <button class="faq-question">
                <span>Aidat ödemelerimi nereden takip edebilirim?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Aidat ödemelerinizi takip etmek için:</p>
                <ul>
                    <li><strong>Üye Paneli:</strong> Web sitemizden üye girişi yaparak görüntüleyebilirsiniz</li>
                    <li><strong>Bordro:</strong> Maaş bordronuzda "Sendika Kesintisi" olarak görünür</li>
                    <li><strong>İletişim:</strong> Genel merkezi arayarak bilgi alabilirsiniz</li>
                </ul>
            </div>
        </div>

        <div class="faq-item" data-category="aidat">
            <button class="faq-question">
                <span>Ücretsiz izindeyken aidat öder miyim?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Ücretsiz izin döneminde maaş almadığınız için aidat kesintisi yapılmaz. Üyeliğiniz devam eder ve haklarınız korunur.</p>
            </div>
        </div>

        <!-- Etkinlik Soruları -->
        <div class="faq-item" data-category="etkinlik">
            <button class="faq-question">
                <span>Sendika etkinliklerine nasıl katılabilirim?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Etkinliklerimizden haberdar olmak için:</p>
                <ul>
                    <li><strong>WhatsApp Grubu:</strong> Haber grubuna katılarak anlık bildirim alın</li>
                    <li><strong>Web Sitesi:</strong> Haber arşivimizi takip edin</li>
                    <li><strong>Sosyal Medya:</strong> Twitter ve Instagram hesaplarımızı takip edin</li>
                    <li><strong>E-posta:</strong> Üye mailinize düzenli bülten gönderilir</li>
                </ul>
            </div>
        </div>

        <div class="faq-item" data-category="etkinlik">
            <button class="faq-question">
                <span>Eğitim programlarına katılım ücretli mi?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Sendikamızın düzenlediği tüm eğitim programları üyelerimiz için <strong>ücretsizdir</strong>.</p>
                <p>Sunulan eğitimler:</p>
                <ul>
                    <li>İş sağlığı ve güvenliği</li>
                    <li>Sendikal haklar eğitimi</li>
                    <li>Mesleki gelişim kursları</li>
                    <li>Liderlik ve iletişim becerileri</li>
                </ul>
            </div>
        </div>

        <div class="faq-item" data-category="etkinlik">
            <button class="faq-question">
                <span>Genel kurul toplantısına kimler katılabilir?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Genel kurul toplantısına tüm üyelerimiz katılabilir ve oy kullanabilir.</p>
                <ul>
                    <li>Toplantı tarihi en az 15 gün önce duyurulur</li>
                    <li>Katılım için üye kimliğinizi yanınızda bulundurun</li>
                    <li>Vekalet ile oy kullanılamaz</li>
                </ul>
            </div>
        </div>

    </div>

    <!-- Bulamadınız mı? -->
    <div class="faq-contact-box">
        <div class="faq-contact-icon">
            <i class="fas fa-question-circle"></i>
        </div>
        <div class="faq-contact-content">
            <h3>Aradığınızı bulamadınız mı?</h3>
            <p>Sorularınız için bizimle iletişime geçebilirsiniz.</p>
        </div>
        <div class="faq-contact-buttons">
            <a href="iletisim.php" class="faq-contact-btn">
                <i class="fas fa-envelope"></i>
                İletişim
            </a>
            <a href="https://wa.me/905001234567" class="faq-contact-btn whatsapp">
                <i class="fab fa-whatsapp"></i>
                WhatsApp
            </a>
        </div>
    </div>
</main>

<?php include 'include/moduller/footer.php'; ?>
