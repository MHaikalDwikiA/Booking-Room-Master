<div id="global-confirm-modal" class="fixed inset-0 z-[100] hidden">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-inverse-surface/40 backdrop-blur-sm transition-opacity"></div>
    
    <!-- Modal Content -->
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-surface rounded-xl shadow-2xl max-w-md w-full overflow-hidden transform transition-all border border-surface-variant">
            
            <!-- Header -->
            <div class="px-6 py-4 border-b border-surface-variant flex justify-between items-start">
                <div class="flex items-center gap-3">
                    <div id="confirm-modal-icon-bg" class="w-10 h-10 rounded-lg bg-error-container text-error flex items-center justify-center shrink-0">
                        <span id="confirm-modal-icon" class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">warning</span>
                    </div>
                    <h3 id="confirm-modal-title" class="font-h2 text-h2 text-on-surface">Batalkan Pemesanan?</h3>
                </div>
                <button class="text-on-surface-variant hover:bg-surface-variant hover:text-on-surface p-1.5 rounded-full transition-colors" onclick="closeGlobalConfirm()">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            
            <!-- Body -->
            <div class="p-6">
                <p id="confirm-modal-message" class="font-body-base text-body-base text-on-surface-variant mb-6 leading-relaxed">
                    Apakah Anda yakin ingin membatalkan booking ini? Tindakan ini tidak dapat dibatalkan dan ruangan akan segera tersedia untuk pengguna lain.
                </p>
                
                <!-- Optional Context Box (e.g. Ruangan / Waktu) -->
                <div id="confirm-modal-context" class="hidden bg-surface-container-lowest border border-outline-variant rounded-lg p-4 font-body-sm text-body-sm text-on-surface-variant">
                </div>
            </div>
            
            <!-- Footer -->
            <div class="px-6 py-4 border-t border-surface-variant bg-surface-container-low flex justify-end gap-3">
                <button type="button" class="px-4 py-2 bg-surface text-on-surface border border-outline rounded-md font-label-md text-label-md font-medium hover:bg-surface-variant transition-colors shadow-sm" onclick="closeGlobalConfirm()" id="confirm-modal-cancel-btn">
                    Tidak, Kembali
                </button>
                <button type="button" class="px-4 py-2 bg-error text-on-error rounded-md font-label-md text-label-md font-medium hover:bg-error/90 shadow-sm transition-colors flex items-center gap-2" id="confirm-modal-confirm-btn">
                    <span id="confirm-modal-confirm-icon" class="material-symbols-outlined text-[18px]">delete</span>
                    <span id="confirm-modal-confirm-text">Ya, Batalkan</span>
                </button>
            </div>
        </div>
    </div>
</div>
