    <!-- Ana İçerik Alanı -->
    <div class="main-container max-w-7xl mx-auto px-4">
        
        <!-- Sol Taraf - Haberler -->
        <div class="news-section">
            <h2 class="news-title">
                <i class="fas fa-newspaper"></i>
                Güncel Haberler
            </h2>
            
            <!-- Haberler Tabs -->
            <div class="tabs-container">
                <button class="tab-btn active" data-tab="son-haberler">Son Haberler</button>
                <button class="tab-btn" data-tab="duyurular">Duyurular</button>
                <button class="tab-btn" data-tab="basin">Basın</button>
            </div>

            <!-- Son Haberler -->
            <div class="tab-content active" id="son-haberler">
                <div class="news-item">
                    <div class="news-image">
                        <img src="https://picsum.photos/seed/news1/200/150" alt="Haber">
                    </div>
                    <div class="news-content">
                        <h3 class="news-item-title">Toplu Sözleşme Görüşmeleri Başladı</h3>
                        <p class="news-item-date"><i class="fas fa-calendar"></i> 5 Aralık 2025</p>
                    </div>
                </div>
                <div class="news-item">
                    <div class="news-image">
                        <img src="https://picsum.photos/seed/news2/200/150" alt="Haber">
                    </div>
                    <div class="news-content">
                        <h3 class="news-item-title">Yeni Üyelik Kampanyası Duyurusu</h3>
                        <p class="news-item-date"><i class="fas fa-calendar"></i> 3 Aralık 2025</p>
                    </div>
                </div>
                <div class="news-item">
                    <div class="news-image">
                        <img src="https://picsum.photos/seed/news3/200/150" alt="Haber">
                    </div>
                    <div class="news-content">
                        <h3 class="news-item-title">Bölge Toplantısı Gerçekleştirildi</h3>
                        <p class="news-item-date"><i class="fas fa-calendar"></i> 1 Aralık 2025</p>
                    </div>
                </div>
            </div>

            <!-- Duyurular -->
            <div class="tab-content" id="duyurular">
                <div class="news-item">
                    <div class="news-image">
                        <img src="https://picsum.photos/seed/ann1/200/150" alt="Duyuru">
                    </div>
                    <div class="news-content">
                        <h3 class="news-item-title">Genel Kurul Tarihi Açıklandı</h3>
                        <p class="news-item-date"><i class="fas fa-calendar"></i> 4 Aralık 2025</p>
                    </div>
                </div>
                <div class="news-item">
                    <div class="news-image">
                        <img src="https://picsum.photos/seed/ann2/200/150" alt="Duyuru">
                    </div>
                    <div class="news-content">
                        <h3 class="news-item-title">Üye Kimlik Kartları Yenileniyor</h3>
                        <p class="news-item-date"><i class="fas fa-calendar"></i> 28 Kasım 2025</p>
                    </div>
                </div>
            </div>

            <!-- Basın -->
            <div class="tab-content" id="basin">
                <div class="news-item">
                    <div class="news-image">
                        <img src="https://picsum.photos/seed/press1/200/150" alt="Basın">
                    </div>
                    <div class="news-content">
                        <h3 class="news-item-title">Basın Açıklaması: Çalışan Hakları</h3>
                        <p class="news-item-date"><i class="fas fa-calendar"></i> 2 Aralık 2025</p>
                    </div>
                </div>
            </div>

            <a href="haber-arsivi.php" class="view-all-btn">
                <span>Tüm Haberler</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <!-- Sağ Taraf - Sidebar -->
        <div class="sidebar">
            
            <!-- Üye Sayacı -->
            <div class="member-counter-card">
                <div class="member-counter-header">
                    <i class="fas fa-users"></i>
                    <span>Güçlü Aile</span>
                </div>
                <div class="member-counter-stats">
                    <div class="counter-item main">
                        <div class="counter-number" data-target="47852">0</div>
                        <div class="counter-label">Toplam Üye</div>
                    </div>
                    <div class="counter-row">
                        <div class="counter-item">
                            <div class="counter-number small" data-target="81">0</div>
                            <div class="counter-label">İl Teşkilatı</div>
                        </div>
                        <div class="counter-item">
                            <div class="counter-number small" data-target="7">0</div>
                            <div class="counter-label">Bölge</div>
                        </div>
                    </div>
                </div>
                <div class="counter-growth">
                    <i class="fas fa-chart-line"></i>
                    <span>Bu ay <strong>+342</strong> yeni üye</span>
                </div>
            </div>

            <!-- Gelişmiş Anket Sistemi -->
            <div class="advanced-poll-card">
                <div class="poll-header">
                    <div class="poll-badge">
                        <i class="fas fa-poll"></i>
                        Aktif Anket
                    </div>
                    <div class="poll-timer">
                        <i class="fas fa-clock"></i>
                        <span id="pollTimer">3 gün kaldı</span>
                    </div>
                </div>
                
                <h3 class="poll-title">2025 yılında en çok hangi konuya öncelik verilmeli?</h3>
                
                <div class="poll-options" id="pollOptions">
                    <label class="poll-option-advanced">
                        <input type="radio" name="advancedPoll" value="maas">
                        <span class="poll-option-content">
                            <span class="poll-option-icon"><i class="fas fa-money-bill-wave"></i></span>
                            <span class="poll-option-text">Maaş Artışı</span>
                            <span class="poll-option-bar" data-percent="45"></span>
                            <span class="poll-option-percent">45%</span>
                        </span>
                    </label>
                    <label class="poll-option-advanced">
                        <input type="radio" name="advancedPoll" value="saglik">
                        <span class="poll-option-content">
                            <span class="poll-option-icon"><i class="fas fa-heartbeat"></i></span>
                            <span class="poll-option-text">Sağlık Hakları</span>
                            <span class="poll-option-bar" data-percent="28"></span>
                            <span class="poll-option-percent">28%</span>
                        </span>
                    </label>
                    <label class="poll-option-advanced">
                        <input type="radio" name="advancedPoll" value="izin">
                        <span class="poll-option-content">
                            <span class="poll-option-icon"><i class="fas fa-umbrella-beach"></i></span>
                            <span class="poll-option-text">İzin Süreleri</span>
                            <span class="poll-option-bar" data-percent="18"></span>
                            <span class="poll-option-percent">18%</span>
                        </span>
                    </label>
                    <label class="poll-option-advanced">
                        <input type="radio" name="advancedPoll" value="egitim">
                        <span class="poll-option-content">
                            <span class="poll-option-icon"><i class="fas fa-graduation-cap"></i></span>
                            <span class="poll-option-text">Eğitim Desteği</span>
                            <span class="poll-option-bar" data-percent="9"></span>
                            <span class="poll-option-percent">9%</span>
                        </span>
                    </label>
                </div>

                <div class="poll-footer">
                    <button class="poll-vote-btn" id="pollVoteBtn">
                        <i class="fas fa-vote-yea"></i>
                        Oy Ver
                    </button>
                    <div class="poll-stats">
                        <span><i class="fas fa-users"></i> 1,247 oy</span>
                    </div>
                </div>

                <div class="poll-success-message" id="pollSuccessMsg">
                    <i class="fas fa-check-circle"></i>
                    Oyunuz başarıyla kaydedildi!
                </div>
            </div>

            <!-- Sosyal Medya Akışı -->
            <div class="social-feed-card">
                <div class="social-feed-header">
                    <h3><i class="fas fa-share-alt"></i> Sosyal Medya</h3>
                    <div class="social-tabs">
                        <button class="social-tab active" data-social="twitter">
                            <i class="fab fa-twitter"></i>
                        </button>
                        <button class="social-tab" data-social="instagram">
                            <i class="fab fa-instagram"></i>
                        </button>
                        <button class="social-tab" data-social="facebook">
                            <i class="fab fa-facebook-f"></i>
                        </button>
                    </div>
                </div>

                <!-- Twitter Feed -->
                <div class="social-feed-content active" id="twitter-feed">
                    <div class="social-post twitter">
                        <div class="social-post-header">
                            <img src="https://picsum.photos/seed/avatar1/50/50" alt="BiTaSen" class="social-avatar">
                            <div class="social-post-info">
                                <span class="social-name">BiTaSen</span>
                                <span class="social-handle">@bitasen</span>
                            </div>
                            <span class="social-time">2 saat önce</span>
                        </div>
                        <p class="social-post-text">Toplu sözleşme görüşmelerinde ilk tur tamamlandı. Üyelerimizin hakları için mücadelemiz devam ediyor! 💪 #BiTaSen #İşçiHakları</p>
                        <div class="social-post-stats">
                            <span><i class="fas fa-heart"></i> 156</span>
                            <span><i class="fas fa-retweet"></i> 42</span>
                            <span><i class="fas fa-comment"></i> 18</span>
                        </div>
                    </div>
                    <div class="social-post twitter">
                        <div class="social-post-header">
                            <img src="https://picsum.photos/seed/avatar1/50/50" alt="BiTaSen" class="social-avatar">
                            <div class="social-post-info">
                                <span class="social-name">BiTaSen</span>
                                <span class="social-handle">@bitasen</span>
                            </div>
                            <span class="social-time">5 saat önce</span>
                        </div>
                        <p class="social-post-text">Bu hafta 127 yeni üyemizi aramızda karşıladık! Ailemiz büyüyor. 🎉 #Sendika #Dayanışma</p>
                        <div class="social-post-stats">
                            <span><i class="fas fa-heart"></i> 234</span>
                            <span><i class="fas fa-retweet"></i> 67</span>
                            <span><i class="fas fa-comment"></i> 31</span>
                        </div>
                    </div>
                </div>

                <!-- Instagram Feed -->
                <div class="social-feed-content" id="instagram-feed">
                    <div class="instagram-grid">
                        <a href="#" class="instagram-item">
                            <img src="https://picsum.photos/seed/ig1/150/150" alt="Instagram">
                            <div class="instagram-overlay">
                                <span><i class="fas fa-heart"></i> 423</span>
                            </div>
                        </a>
                        <a href="#" class="instagram-item">
                            <img src="https://picsum.photos/seed/ig2/150/150" alt="Instagram">
                            <div class="instagram-overlay">
                                <span><i class="fas fa-heart"></i> 312</span>
                            </div>
                        </a>
                        <a href="#" class="instagram-item">
                            <img src="https://picsum.photos/seed/ig3/150/150" alt="Instagram">
                            <div class="instagram-overlay">
                                <span><i class="fas fa-heart"></i> 567</span>
                            </div>
                        </a>
                        <a href="#" class="instagram-item">
                            <img src="https://picsum.photos/seed/ig4/150/150" alt="Instagram">
                            <div class="instagram-overlay">
                                <span><i class="fas fa-heart"></i> 198</span>
                            </div>
                        </a>
                        <a href="#" class="instagram-item">
                            <img src="https://picsum.photos/seed/ig5/150/150" alt="Instagram">
                            <div class="instagram-overlay">
                                <span><i class="fas fa-heart"></i> 445</span>
                            </div>
                        </a>
                        <a href="#" class="instagram-item">
                            <img src="https://picsum.photos/seed/ig6/150/150" alt="Instagram">
                            <div class="instagram-overlay">
                                <span><i class="fas fa-heart"></i> 289</span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Facebook Feed -->
                <div class="social-feed-content" id="facebook-feed">
                    <div class="social-post facebook">
                        <div class="social-post-header">
                            <img src="https://picsum.photos/seed/avatar1/50/50" alt="BiTaSen" class="social-avatar">
                            <div class="social-post-info">
                                <span class="social-name">BiTaSen - Bireysel Taşıyıcılar Sendikası</span>
                            </div>
                            <span class="social-time">Dün</span>
                        </div>
                        <p class="social-post-text">📢 Önemli Duyuru: Genel Kurul toplantımız 20 Aralık 2025 tarihinde gerçekleştirilecektir. Tüm üyelerimizi bekliyoruz!</p>
                        <div class="social-post-stats">
                            <span><i class="fas fa-thumbs-up"></i> 89</span>
                            <span><i class="fas fa-comment"></i> 12</span>
                            <span><i class="fas fa-share"></i> 24</span>
                        </div>
                    </div>
                </div>

                <div class="social-feed-footer">
                    <a href="#" class="social-follow-btn twitter">
                        <i class="fab fa-twitter"></i> Takip Et
                    </a>
                    <a href="#" class="social-follow-btn instagram">
                        <i class="fab fa-instagram"></i> Takip Et
                    </a>
                    <a href="#" class="social-follow-btn facebook">
                        <i class="fab fa-facebook-f"></i> Beğen
                    </a>
                </div>
            </div>

            <!-- Hızlı Linkler -->
            <div class="sidebar-card">
                <h3 class="sidebar-title">
                    <i class="fas fa-link"></i>
                    Hızlı Erişim
                </h3>
                <div class="quick-links">
                    <a href="sss.php" class="quick-link">
                        <i class="fas fa-question-circle"></i>
                        <span>Sıkça Sorulan Sorular</span>
                    </a>
                    <a href="kurumsal.php" class="quick-link">
                        <i class="fas fa-file-alt"></i>
                        <span>Sendika Tüzüğü</span>
                    </a>
                    <a href="istek-sikayet-oneri.php" class="quick-link">
                        <i class="fas fa-headset"></i>
                        <span>Destek Talebi</span>
                    </a>
                    <a href="dijital-kutuphane.php" class="quick-link">
                        <i class="fas fa-download"></i>
                        <span>Formlar ve Belgeler</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
