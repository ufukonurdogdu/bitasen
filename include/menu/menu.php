    <!-- Navigation -->
    <nav>
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between flex-wrap gap-4">
                
                <!-- Hamburger Button (Mobile) -->
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                    <span>Menü</span>
                </button>

                <!-- Desktop Menu -->
                <div class="nav-menu" id="navMenu">
                    <!-- Close Button (Mobile) -->
                    <button class="mobile-menu-close" id="mobileMenuClose">
                        <i class="fas fa-times"></i>
                    </button>

                    <!-- Anasayfa -->
                    <a href="index.php" class="nav-item">
                        <i class="fas fa-home"></i>
                        <span>Anasayfa</span>
                    </a>

                    <!-- Kurumsal Dropdown -->
                    <div class="nav-item has-dropdown">
                        <i class="fas fa-building"></i>
                        <span>Kurumsal</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                        <div class="dropdown-menu">
                            <a href="kurumsal.php" class="dropdown-item">
                                <i class="fas fa-info-circle"></i>
                                <span>Genel Bilgi</span>
                            </a>
                            <a href="yonetim-kurulu.php" class="dropdown-item">
                                <i class="fas fa-users"></i>
                                <span>Yönetim Kurulu</span>
                            </a>
                            <a href="denetim-kurulu.php" class="dropdown-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Denetim Kurulu</span>
                            </a>
                            <a href="disiplin-kurulu.php" class="dropdown-item">
                                <i class="fas fa-gavel"></i>
                                <span>Disiplin Kurulu</span>
                            </a>
                            <a href="bolge-baskanliklari.php" class="dropdown-item">
                                <i class="fas fa-map"></i>
                                <span>Bölge Başkanlıkları</span>
                            </a>
                            <a href="il-baskanliklari.php" class="dropdown-item">
                                <i class="fas fa-city"></i>
                                <span>İl Başkanlıkları</span>
                            </a>
                        </div>
                    </div>

                    <!-- Tarihçe Dropdown -->
                    <div class="nav-item has-dropdown">
                        <i class="fas fa-history"></i>
                        <span>Tarihçe</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                        <div class="dropdown-menu">
                            <a href="uzun-tarihce.php" class="dropdown-item">
                                <i class="fas fa-book"></i>
                                <span>Uzun Tarihçe</span>
                            </a>
                            <a href="eylemlerimiz.php" class="dropdown-item">
                                <i class="fas fa-fist-raised"></i>
                                <span>Eylemlerimiz</span>
                            </a>
                        </div>
                    </div>

                    <!-- Bilgi Merkezi Dropdown -->
                    <div class="nav-item has-dropdown">
                        <i class="fas fa-info-circle"></i>
                        <span>Bilgi Merkezi</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                        <div class="dropdown-menu">
                            <a href="haber-arsivi.php" class="dropdown-item">
                                <i class="fas fa-archive"></i>
                                <span>Haber Arşivi</span>
                            </a>
                            <a href="video-galeri.php" class="dropdown-item">
                                <i class="fas fa-video"></i>
                                <span>Video Galeri</span>
                            </a>
                            <a href="foto-galeri.php" class="dropdown-item">
                                <i class="fas fa-images"></i>
                                <span>Foto Galeri</span>
                            </a>
                            <a href="yayinlarimiz.php" class="dropdown-item">
                                <i class="fas fa-book-open"></i>
                                <span>Yayınlarımız</span>
                            </a>
                            <a href="dijital-kutuphane.php" class="dropdown-item">
                                <i class="fas fa-database"></i>
                                <span>Dijital Kütüphane</span>
                            </a>
                            <a href="sss.php" class="dropdown-item">
                                <i class="fas fa-question-circle"></i>
                                <span>SSS</span>
                            </a>
                        </div>
                    </div>

                    <!-- İstek Şikayet -->
                    <a href="istek-sikayet-oneri.php" class="nav-item">
                        <i class="fas fa-comment-dots"></i>
                        <span>İstek/Şikayet</span>
                    </a>

                    <!-- İletişim -->
                    <a href="iletisim.php" class="nav-item">
                        <i class="fas fa-envelope"></i>
                        <span>İletişim</span>
                    </a>
                </div>

                <!-- Search Box -->
                <div class="search-container">
                    <div class="search-box" id="searchBox">
                        <input type="text" placeholder="Site içinde ara..." id="searchInput" autocomplete="off">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <!-- Search Results Dropdown -->
                    <div class="search-results" id="searchResults"></div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>
