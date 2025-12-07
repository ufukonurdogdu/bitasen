// ==================== SAYFA YÜKLENDİĞİNDE ====================
document.addEventListener('DOMContentLoaded', function() {
    initThemeToggle();
    initAnnouncementPopup();
    initLoginModal();
    initMobileMenu();
    initSiteSearch();
    initSlider();
    initTabs();
    initFAQ();
    initMemberCounter();
    initAdvancedPoll();
    initSocialFeed();
    initWhatsAppModal();
});

// ==================== DARK/LIGHT MODE ====================
function initThemeToggle() {
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    
    if (!themeToggle) return;

    // Kayıtlı temayı kontrol et
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme);

    themeToggle.addEventListener('click', function() {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeIcon(newTheme);
    });

    function updateThemeIcon(theme) {
        if (themeIcon) {
            themeIcon.className = theme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
        }
    }
}

// ==================== DUYURU POPUP ====================
function initAnnouncementPopup() {
    const popup = document.getElementById('announcementPopup');
    const closeBtn = document.getElementById('announcementClose');
    const dismissBtn = document.getElementById('announcementDismiss');
    const dontShowCheckbox = document.getElementById('dontShowAgain');
    
    if (!popup) return;

    // Bugün gösterilmemeli mi kontrol et
    const today = new Date().toDateString();
    const lastDismissed = localStorage.getItem('announcementDismissed');
    
    if (lastDismissed !== today) {
        // 1 saniye sonra popup'ı göster
        setTimeout(() => {
            popup.classList.add('active');
        }, 1000);
    }

    function closePopup() {
        popup.classList.remove('active');
        
        if (dontShowCheckbox && dontShowCheckbox.checked) {
            localStorage.setItem('announcementDismissed', today);
        }
    }

    if (closeBtn) closeBtn.addEventListener('click', closePopup);
    if (dismissBtn) dismissBtn.addEventListener('click', closePopup);
    
    popup.addEventListener('click', function(e) {
        if (e.target === popup) closePopup();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && popup.classList.contains('active')) {
            closePopup();
        }
    });
}

// ==================== ÜYE GİRİŞ MODAL ====================
function initLoginModal() {
    const modal = document.getElementById('loginModal');
    const loginBtn = document.getElementById('loginBtn');
    const closeBtn = document.getElementById('loginModalClose');
    const loginTabs = document.querySelectorAll('.login-tab');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    
    if (!modal || !loginBtn) return;

    loginBtn.addEventListener('click', function() {
        modal.classList.add('active');
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            modal.classList.remove('active');
        });
    }

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.remove('active');
        }
    });

    // Tab değişimi
    loginTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');
            
            loginTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            if (tabId === 'login') {
                loginForm.classList.add('active');
                registerForm.classList.remove('active');
            } else {
                loginForm.classList.remove('active');
                registerForm.classList.add('active');
            }
        });
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            modal.classList.remove('active');
        }
    });
}

// Şifre göster/gizle
function togglePassword(btn) {
    const input = btn.parentElement.querySelector('input');
    const icon = btn.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
}

// Giriş form handler
function handleLogin(form) {
    const username = form.querySelector('[name="username"]').value;
    const password = form.querySelector('[name="password"]').value;
    
    if (!username || !password) {
        alert('Lütfen tüm alanları doldurun.');
        return false;
    }
    
    // Demo: Başarılı giriş simülasyonu
    alert('Giriş başarılı! Hoş geldiniz.');
    document.getElementById('loginModal').classList.remove('active');
    return false;
}

// Kayıt form handler
function handleRegister(form) {
    const tcno = form.querySelector('[name="tcno"]').value;
    const phone = form.querySelector('[name="phone"]').value;
    const email = form.querySelector('[name="email"]').value;
    const terms = form.querySelector('[name="terms"]').checked;
    
    if (tcno.length !== 11) {
        alert('TC Kimlik No 11 haneli olmalıdır.');
        return false;
    }
    
    if (!terms) {
        alert('Üyelik sözleşmesini kabul etmelisiniz.');
        return false;
    }
    
    alert('Kayıt başvurunuz alındı! Size en kısa sürede dönüş yapılacaktır.');
    document.getElementById('loginModal').classList.remove('active');
    return false;
}

// ==================== SSS (FAQ) ====================
function initFAQ() {
    const faqItems = document.querySelectorAll('.faq-item');
    const faqCategories = document.querySelectorAll('.faq-category');
    const faqSearch = document.getElementById('faqSearch');
    
    if (faqItems.length === 0) return;

    // Accordion
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        question.addEventListener('click', function() {
            const isOpen = item.classList.contains('open');
            
            // Diğerlerini kapat
            faqItems.forEach(i => i.classList.remove('open'));
            
            // Bu öğeyi aç/kapat
            if (!isOpen) {
                item.classList.add('open');
            }
        });
    });

    // Kategori filtreleme
    faqCategories.forEach(cat => {
        cat.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            
            faqCategories.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            
            faqItems.forEach(item => {
                if (category === 'all' || item.getAttribute('data-category') === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // Arama
    if (faqSearch) {
        faqSearch.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            
            faqItems.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (text.includes(query)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
}

// ==================== ÜYE SAYACI ANİMASYONU ====================
function initMemberCounter() {
    const counters = document.querySelectorAll('.counter-number[data-target]');
    
    if (counters.length === 0) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => observer.observe(counter));

    function animateCounter(counter) {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;

        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                counter.textContent = target.toLocaleString('tr-TR');
                clearInterval(timer);
            } else {
                counter.textContent = Math.floor(current).toLocaleString('tr-TR');
            }
        }, 16);
    }
}

// ==================== GELİŞMİŞ ANKET ====================
function initAdvancedPoll() {
    const pollOptions = document.querySelectorAll('.poll-option-advanced');
    const voteBtn = document.getElementById('pollVoteBtn');
    const successMsg = document.getElementById('pollSuccessMsg');
    
    if (pollOptions.length === 0) return;

    // Progress bar animasyonu
    pollOptions.forEach(option => {
        const bar = option.querySelector('.poll-option-bar');
        const percent = option.querySelector('.poll-option-percent');
        if (bar && percent) {
            const value = parseInt(percent.textContent);
            bar.style.setProperty('--percent', value + '%');
        }
    });

    if (voteBtn) {
        voteBtn.addEventListener('click', function() {
            const selected = document.querySelector('input[name="advancedPoll"]:checked');
            
            if (!selected) {
                alert('Lütfen bir seçenek seçin.');
                return;
            }

            // Oy verme animasyonu
            voteBtn.disabled = true;
            voteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Kaydediliyor...';

            setTimeout(() => {
                voteBtn.style.display = 'none';
                if (successMsg) {
                    successMsg.classList.add('show');
                }

                // Progress barları güncelle
                pollOptions.forEach(option => {
                    const bar = option.querySelector('.poll-option-bar');
                    const percent = option.querySelector('.poll-option-percent');
                    if (bar) {
                        bar.style.width = bar.style.getPropertyValue('--percent');
                    }
                });
            }, 1000);
        });
    }
}

// ==================== SOSYAL MEDYA AKIŞI ====================
function initSocialFeed() {
    const socialTabs = document.querySelectorAll('.social-tab');
    
    if (socialTabs.length === 0) return;

    socialTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const social = this.getAttribute('data-social');
            
            socialTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            document.querySelectorAll('.social-feed-content').forEach(content => {
                content.classList.remove('active');
            });
            
            const targetFeed = document.getElementById(social + '-feed');
            if (targetFeed) {
                targetFeed.classList.add('active');
            }
        });
    });
}

// ==================== SİTE GENELİ ARAMA ====================
function initSiteSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    
    if (!searchInput || !searchResults) return;

    const siteContent = [
        { title: 'Anasayfa', url: 'index.php', icon: 'fa-home', description: 'BiTaSen ana sayfa', keywords: 'anasayfa ana sayfa giriş home' },
        { title: 'Kurumsal', url: 'kurumsal.php', icon: 'fa-building', description: 'Sendika hakkında bilgiler', keywords: 'kurumsal hakkında about sendika' },
        { title: 'Yönetim Kurulu', url: 'yonetim-kurulu.php', icon: 'fa-users', description: 'Yönetim kurulu üyeleri', keywords: 'yönetim kurulu başkan üyeler' },
        { title: 'Denetim Kurulu', url: 'denetim-kurulu.php', icon: 'fa-check-circle', description: 'Denetim kurulu üyeleri', keywords: 'denetim kurulu denetçi' },
        { title: 'Disiplin Kurulu', url: 'disiplin-kurulu.php', icon: 'fa-gavel', description: 'Disiplin kurulu üyeleri', keywords: 'disiplin kurulu' },
        { title: 'Bölge Başkanlıkları', url: 'bolge-baskanliklari.php', icon: 'fa-map', description: 'Bölge başkanlıkları', keywords: 'bölge başkanlık region' },
        { title: 'İl Başkanlıkları', url: 'il-baskanliklari.php', icon: 'fa-city', description: 'İl temsilcilikleri', keywords: 'il başkanlık şehir istanbul ankara' },
        { title: 'Uzun Tarihçe', url: 'uzun-tarihce.php', icon: 'fa-book', description: 'Sendika tarihi', keywords: 'tarihçe tarih history kuruluş' },
        { title: 'Eylemlerimiz', url: 'eylemlerimiz.php', icon: 'fa-fist-raised', description: 'Eylemler ve etkinlikler', keywords: 'eylem etkinlik miting' },
        { title: 'Haber Arşivi', url: 'haber-arsivi.php', icon: 'fa-archive', description: 'Tüm haberler', keywords: 'haber arşiv news duyuru' },
        { title: 'Video Galeri', url: 'video-galeri.php', icon: 'fa-video', description: 'Video içerikler', keywords: 'video galeri film izle' },
        { title: 'Foto Galeri', url: 'foto-galeri.php', icon: 'fa-images', description: 'Fotoğraf galerisi', keywords: 'foto fotoğraf galeri resim' },
        { title: 'Yayınlarımız', url: 'yayinlarimiz.php', icon: 'fa-book-open', description: 'Dergi ve yayınlar', keywords: 'yayın dergi broşür' },
        { title: 'Dijital Kütüphane', url: 'dijital-kutuphane.php', icon: 'fa-database', description: 'Dijital dökümanlar', keywords: 'dijital kütüphane pdf döküman' },
        { title: 'Sıkça Sorulan Sorular', url: 'sss.php', icon: 'fa-question-circle', description: 'SSS - Yardım', keywords: 'sss sıkça sorulan sorular faq yardım' },
        { title: 'İstek / Şikayet', url: 'istek-sikayet-oneri.php', icon: 'fa-comment-dots', description: 'Görüş ve öneriler', keywords: 'istek şikayet öneri talep feedback' },
        { title: 'İletişim', url: 'iletisim.php', icon: 'fa-envelope', description: 'İletişim bilgileri', keywords: 'iletişim contact adres telefon email' },
        { title: 'Üyelik', url: 'kurumsal.php', icon: 'fa-id-card', description: 'Üyelik bilgileri', keywords: 'üyelik üye membership kayıt başvuru' },
        { title: 'WhatsApp Grubu', url: 'index.php', icon: 'fa-whatsapp', description: 'Haber grubuna katılın', keywords: 'whatsapp grup haber bildirim' }
    ];

    let debounceTimer;

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = this.value.trim().toLowerCase();

        if (query.length < 2) {
            searchResults.classList.remove('active');
            return;
        }

        debounceTimer = setTimeout(() => {
            const results = searchSite(query, siteContent);
            displaySearchResults(results, searchResults);
        }, 200);
    });

    searchInput.addEventListener('focus', function() {
        if (this.value.trim().length >= 2) {
            const results = searchSite(this.value.trim().toLowerCase(), siteContent);
            displaySearchResults(results, searchResults);
        }
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.search-container')) {
            searchResults.classList.remove('active');
        }
    });

    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            searchResults.classList.remove('active');
            this.blur();
        }
    });
}

function searchSite(query, content) {
    const results = [];
    const queryWords = query.split(/\s+/);

    content.forEach(item => {
        let score = 0;
        queryWords.forEach(word => {
            if (word.length < 2) return;
            if (item.title.toLowerCase().includes(word)) score += 10;
            if (item.description.toLowerCase().includes(word)) score += 5;
            if (item.keywords.toLowerCase().includes(word)) score += 3;
        });
        if (score > 0) results.push({ ...item, score });
    });

    return results.sort((a, b) => b.score - a.score).slice(0, 8);
}

function displaySearchResults(results, container) {
    if (results.length === 0) {
        container.innerHTML = '<div class="search-no-results"><i class="fas fa-search"></i><p>Sonuç bulunamadı</p></div>';
    } else {
        container.innerHTML = results.map(item => `
            <a href="${item.url}" class="search-result-item">
                <div class="search-result-icon"><i class="fas ${item.icon}"></i></div>
                <div class="search-result-content">
                    <div class="search-result-title">${item.title}</div>
                    <div class="search-result-desc">${item.description}</div>
                </div>
            </a>
        `).join('');
    }
    container.classList.add('active');
}

// ==================== MOBİL MENÜ ====================
function initMobileMenu() {
    const menuBtn = document.getElementById('mobileMenuBtn');
    const closeBtn = document.getElementById('mobileMenuClose');
    const navMenu = document.getElementById('navMenu');
    const overlay = document.getElementById('mobileMenuOverlay');
    const dropdownItems = document.querySelectorAll('.nav-item.has-dropdown');

    if (!menuBtn || !navMenu) return;

    menuBtn.addEventListener('click', function(e) {
        e.preventDefault();
        openMobileMenu();
    });

    if (closeBtn) closeBtn.addEventListener('click', closeMobileMenu);
    if (overlay) overlay.addEventListener('click', closeMobileMenu);

    dropdownItems.forEach(item => {
        item.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                const isDropdownArea = e.target.closest('.has-dropdown') && !e.target.closest('.dropdown-menu');
                if (isDropdownArea) {
                    e.preventDefault();
                    dropdownItems.forEach(other => {
                        if (other !== this) other.classList.remove('open');
                    });
                    this.classList.toggle('open');
                }
            }
        });
    });

    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            closeMobileMenu();
            dropdownItems.forEach(item => item.classList.remove('open'));
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeMobileMenu();
    });

    function openMobileMenu() {
        navMenu.classList.add('active');
        if (overlay) overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeMobileMenu() {
        navMenu.classList.remove('active');
        if (overlay) overlay.classList.remove('active');
        document.body.style.overflow = '';
        dropdownItems.forEach(item => item.classList.remove('open'));
    }
}

// ==================== SLIDER ====================
function initSlider() {
    const slides = document.querySelectorAll('.slide');
    const thumbnails = document.querySelectorAll('.thumbnail');
    
    if (slides.length === 0) return;

    let currentSlide = 0;
    let autoSlideInterval;

    function showSlide(index) {
        slides.forEach(slide => slide.classList.remove('active'));
        thumbnails.forEach(thumb => thumb.classList.remove('active'));

        if (index >= slides.length) currentSlide = 0;
        else if (index < 0) currentSlide = slides.length - 1;
        else currentSlide = index;

        slides[currentSlide].classList.add('active');
        if (thumbnails[currentSlide]) thumbnails[currentSlide].classList.add('active');
    }

    function nextSlide() { showSlide(currentSlide + 1); }
    function startAutoSlide() { autoSlideInterval = setInterval(nextSlide, 5000); }
    function stopAutoSlide() { clearInterval(autoSlideInterval); }

    thumbnails.forEach((thumb, index) => {
        thumb.addEventListener('click', () => {
            stopAutoSlide();
            showSlide(index);
            startAutoSlide();
        });
    });

    const sliderMain = document.querySelector('.slider-main');
    if (sliderMain) {
        sliderMain.addEventListener('mouseenter', stopAutoSlide);
        sliderMain.addEventListener('mouseleave', startAutoSlide);
    }

    showSlide(0);
    startAutoSlide();
}

// ==================== TABS ====================
function initTabs() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    if (tabBtns.length === 0) return;

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');

            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));

            this.classList.add('active');
            const targetContent = document.getElementById(tabId);
            if (targetContent) targetContent.classList.add('active');
        });
    });
}

// ==================== WHATSAPP MODAL ====================
function initWhatsAppModal() {
    const modal = document.getElementById('whatsappModal');
    const footerBtn = document.getElementById('footerWhatsappBtn');
    const closeBtn = document.getElementById('whatsappModalClose');
    const cancelBtn = document.getElementById('whatsappCancelBtn');
    const submitBtn = document.getElementById('whatsappSubmitBtn');
    const phoneInput = document.getElementById('whatsappPhoneInput');
    const footerInput = document.getElementById('footerPhoneInput');

    if (!modal) return;

    if (footerBtn) {
        footerBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (footerInput && phoneInput) phoneInput.value = footerInput.value;
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    }

    function closeModal() {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function(e) { if (e.target === modal) closeModal(); });

    if (submitBtn) {
        submitBtn.addEventListener('click', function() {
            const phone = phoneInput ? phoneInput.value.trim() : '';
            if (!/^[0-9]{10}$/.test(phone)) {
                alert('Lütfen geçerli bir telefon numarası girin (10 haneli)');
                return;
            }
            alert('Kaydınız alındı! WhatsApp grubuna ekleneceksiniz.');
            closeModal();
            if (phoneInput) phoneInput.value = '';
            if (footerInput) footerInput.value = '';
        });
    }

    if (phoneInput) phoneInput.addEventListener('input', function() { this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10); });
    if (footerInput) footerInput.addEventListener('input', function() { this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10); });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('active')) closeModal();
    });
}

// ==================== ANKET ====================
function submitPoll() {
    const selected = document.querySelector('input[name="poll"]:checked');
    if (!selected) { alert('Lütfen bir seçenek seçin.'); return; }
    alert('Oyunuz kaydedildi! Teşekkür ederiz.');
}

// ==================== FORM DOĞRULAMA ====================
function validateContactForm(form) {
    const name = form.querySelector('[name="name"]');
    const email = form.querySelector('[name="email"]');
    const subject = form.querySelector('[name="subject"]');
    const message = form.querySelector('[name="message"]');

    if (!name.value.trim()) { alert('Lütfen adınızı girin.'); name.focus(); return false; }
    if (!email.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) { alert('Lütfen geçerli bir e-posta adresi girin.'); email.focus(); return false; }
    if (!subject.value.trim()) { alert('Lütfen konu seçin.'); subject.focus(); return false; }
    if (!message.value.trim()) { alert('Lütfen mesajınızı yazın.'); message.focus(); return false; }

    alert('Mesajınız gönderildi! En kısa sürede size dönüş yapacağız.');
    form.reset();
    return false;
}
