<!-- jQuery (Required for DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<!-- DataTables Buttons & Select for advanced features -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTables automatically for elements with .datatable class
        if ($('.datatable').length > 0) {
            $('.datatable').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                }
            });
        }

        // Inline edit setup for editable datatables
        if ($('.datatable-editable').length > 0) {
            var table = $('.datatable-editable').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                }
            });

            // Basic logic for inline editing using contenteditable cells
            $('.datatable-editable').on('blur', 'td[contenteditable="true"]', function() {
                var cell = table.cell(this);
                var newValue = $(this).text();
                // Optionally add an AJAX request here to save the data securely
                console.log('Value updated to: ' + newValue);
            });
        }
    });

    // Mobile Sidebar Toggle
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        
        if (sidebar.classList.contains('-translate-x-full')) {
            // Buka Sidebar
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
            overlay.classList.remove('hidden');
            setTimeout(() => overlay.classList.remove('opacity-0'), 10);
        } else {
            // Tutup Sidebar
            sidebar.classList.remove('translate-x-0');
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('opacity-0');
            setTimeout(() => overlay.classList.add('hidden'), 300);
        }
    }
</script>

<script>
    let confirmModalCallback = null;

    function openGlobalConfirm(options) {
        document.getElementById('confirm-modal-title').innerText = options.title || 'Konfirmasi';
        document.getElementById('confirm-modal-message').innerText = options.message || 'Apakah Anda yakin?';
        
        const confirmBtn = document.getElementById('confirm-modal-confirm-btn');
        const confirmIcon = document.getElementById('confirm-modal-confirm-icon');
        const confirmText = document.getElementById('confirm-modal-confirm-text');
        const iconBg = document.getElementById('confirm-modal-icon-bg');
        const icon = document.getElementById('confirm-modal-icon');

        confirmText.innerText = options.confirmText || 'Ya, Lanjutkan';
        
        const contextBox = document.getElementById('confirm-modal-context');
        if(options.contextHtml) {
            contextBox.innerHTML = options.contextHtml;
            contextBox.classList.remove('hidden');
        } else {
            contextBox.classList.add('hidden');
        }

        if (options.theme === 'danger') {
            confirmBtn.className = 'px-4 py-2 bg-error text-on-error rounded-md font-label-md text-label-md font-medium hover:bg-error/90 shadow-sm transition-colors flex items-center gap-2';
            iconBg.className = 'w-10 h-10 rounded-lg bg-error-container text-error flex items-center justify-center shrink-0';
            icon.innerText = options.icon || 'warning';
            confirmIcon.innerText = options.confirmIcon || 'delete';
        } else if (options.theme === 'warning') {
            confirmBtn.className = 'px-4 py-2 bg-tertiary text-on-tertiary rounded-md font-label-md text-label-md font-medium hover:bg-tertiary/90 shadow-sm transition-colors flex items-center gap-2';
            iconBg.className = 'w-10 h-10 rounded-lg bg-tertiary-container text-tertiary flex items-center justify-center shrink-0';
            icon.innerText = options.icon || 'error';
            confirmIcon.innerText = options.confirmIcon || 'warning';
        } else {
            confirmBtn.className = 'px-4 py-2 bg-primary text-on-primary rounded-md font-label-md text-label-md font-medium hover:bg-primary/90 shadow-sm transition-colors flex items-center gap-2';
            iconBg.className = 'w-10 h-10 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0';
            icon.innerText = options.icon || 'info';
            confirmIcon.innerText = options.confirmIcon || 'check';
        }

        if(options.confirmIcon === false) {
            confirmIcon.classList.add('hidden');
        } else {
            confirmIcon.classList.remove('hidden');
        }

        confirmModalCallback = options.onConfirm;
        document.getElementById('global-confirm-modal').classList.remove('hidden');
    }

    function closeGlobalConfirm() {
        document.getElementById('global-confirm-modal').classList.add('hidden');
        confirmModalCallback = null;
    }

    document.getElementById('confirm-modal-confirm-btn').addEventListener('click', function() {
        if(confirmModalCallback) {
            confirmModalCallback();
        }
    });

    $(document).on('submit', 'form[data-confirm]', function(e) {
        e.preventDefault();
        const form = this;
        const message = form.getAttribute('data-confirm');
        const title = form.getAttribute('data-confirm-title') || 'Konfirmasi';
        const confirmText = form.getAttribute('data-confirm-text') || 'Ya, Lanjutkan';
        const theme = form.getAttribute('data-confirm-theme') || 'danger';
        const icon = form.getAttribute('data-confirm-icon');
        
        let contextHtml = '';
        if(form.getAttribute('data-context-1')) {
            contextHtml += `<div class="flex items-center gap-2 mb-2"><span class="material-symbols-outlined text-[16px]">domain</span> ${form.getAttribute('data-context-1')}</div>`;
        }
        if(form.getAttribute('data-context-2')) {
            contextHtml += `<div class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">schedule</span> ${form.getAttribute('data-context-2')}</div>`;
        }

        openGlobalConfirm({
            title: title,
            message: message,
            confirmText: confirmText,
            theme: theme,
            confirmIcon: icon,
            contextHtml: contextHtml,
            onConfirm: function() {
                form.removeAttribute('data-confirm');
                form.submit();
            }
        });
    });
</script>

@stack('scripts')
