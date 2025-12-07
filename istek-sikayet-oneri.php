<?php
$pageTitle = 'İstek, Şikayet, Öneri';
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
            <span class="breadcrumb-item active">İstek, Şikayet, Öneri</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 py-12">
        <h1 class="page-title" style="text-align: center;">İstek, Şikayet, Öneri</h1>
        <p class="page-subtitle" style="text-align: center;">Bize ulaşın! İstek, şikayet ve önerilerinizi bize iletin.</p>

        <div class="form-container">
            <div class="info-box">
                <h3><i class="fas fa-info-circle"></i> Bilgi</h3>
                <p>Lütfen formları eksiksiz doldurunuz. Verdiğiniz bilgiler gizli tutulacaktır.</p>
            </div>

            <div class="success-message" id="successMessage">
                <i class="fas fa-check-circle"></i>
                Teşekkür ederiz! Mesajınız başarıyla gönderilmiştir.
            </div>

            <div class="error-message" id="errorMessage">
                <i class="fas fa-times-circle"></i>
                <span id="errorText">Hata oluştu.</span>
            </div>

            <form id="requestForm">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Ad Soyad <span class="form-required">*</span></label>
                        <input type="text" class="form-input" id="fullName" placeholder="Adınız Soyadınız" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">E-mail <span class="form-required">*</span></label>
                        <input type="email" class="form-input" id="email" placeholder="ornek@email.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Telefon <span class="form-required">*</span></label>
                        <input type="tel" class="form-input" id="phone" placeholder="0555 555 5555" required>
                    </div>
                </div>

                <div class="form-row-half">
                    <div class="form-group">
                        <label class="form-label">Başlık <span class="form-required">*</span></label>
                        <input type="text" class="form-input" id="subject" placeholder="Konunun başlığı" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori <span class="form-required">*</span></label>
                        <select class="form-select" id="category" required>
                            <option value="">-- Seçiniz --</option>
                            <option value="istek">İstek</option>
                            <option value="sikayet">Şikayet</option>
                            <option value="oneri">Öneri</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label class="form-label">Mesaj <span class="form-required">*</span></label>
                    <textarea class="form-textarea" id="message" placeholder="Detaylı olarak açıklayınız..." required></textarea>
                    <div class="form-help">Minimum 20 karakter, maksimum 2000 karakter</div>
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 600;">
                        <input type="checkbox" id="privacy" required>
                        <span>Bilgilerimin gizli tutulacağını anladım <span class="form-required">*</span></span>
                    </label>
                </div>

                <div class="form-buttons">
                    <button type="reset" class="btn btn-secondary"><i class="fas fa-redo"></i> Temizle</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Gönder</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('requestForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const message = document.getElementById('message').value.trim();
            const successMsg = document.getElementById('successMessage');
            const errorMsg = document.getElementById('errorMessage');
            const errorText = document.getElementById('errorText');

            if (message.length < 20) {
                errorText.textContent = 'Mesaj en az 20 karakter olmalıdır.';
                errorMsg.style.display = 'block';
                successMsg.style.display = 'none';
                return;
            }

            errorMsg.style.display = 'none';
            successMsg.style.display = 'block';
            setTimeout(() => {
                this.reset();
                successMsg.style.display = 'none';
            }, 3000);
        });
    </script>

<?php include 'include/moduller/footer-simple.php'; ?>
