        <!-- WhatsApp Modal -->
        <div class="whatsapp-modal" id="whatsappModal">
            <div class="whatsapp-modal-content">
                <button class="whatsapp-modal-close" id="closeWhatsappModal">
                    <i class="fas fa-times"></i>
                </button>
                
                <div class="whatsapp-modal-header">
                    <div class="whatsapp-modal-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h2 class="whatsapp-modal-title">WhatsApp Aboneliği</h2>
                    <p class="whatsapp-modal-subtitle">Son haberleri WhatsApp üzerinden doğrudan alın ve güncel kalın. Lütfen telefon numaranızı girin.</p>
                </div>

                <form class="whatsapp-form" id="whatsappForm">
                    <div class="whatsapp-form-group">
                        <label class="whatsapp-form-label">Telefon Numarası</label>
                        <div class="whatsapp-phone-input-wrapper">
                            <div class="whatsapp-country-code">0</div>
                            <input 
                                type="tel" 
                                class="whatsapp-phone-input" 
                                id="whatsappPhone" 
                                placeholder="5XX XXX XXXX"
                                maxlength="13"
                            >
                        </div>
                        <div class="whatsapp-error-message" id="whatsappError"></div>
                        <div class="whatsapp-success-message" id="whatsappSuccess"></div>
                    </div>

                    <div class="whatsapp-buttons">
                        <button type="button" class="whatsapp-btn whatsapp-btn-secondary" id="cancelWhatsappBtn">
                            İptal
                        </button>
                        <button type="submit" class="whatsapp-btn whatsapp-btn-primary">
                            <i class="fab fa-whatsapp"></i>
                            Abone Ol
                        </button>
                    </div>
                </form>
            </div>
        </div>
