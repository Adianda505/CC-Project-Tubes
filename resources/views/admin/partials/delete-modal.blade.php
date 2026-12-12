{{-- MODAL KONFIRMASI (POP UP CUSTOM, BUKAN DIALOG DEFAULT BROWSER) --}}
<div id="delete-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center
    bg-gray-900/50 p-4"
    role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">

    {{-- Pop up responsif: full width di layar kecil/non-default,
         max-w-md di layar lebih besar, dapat di-scroll bila penuh --}}
    <div class="w-full max-w-md max-h-full overflow-y-auto
        bg-white rounded-xl shadow-lg p-6">

        <div class="flex items-start gap-4">

            <div id="delete-modal-icon"
                class="flex items-center justify-center w-11 h-11
                rounded-full shrink-0 bg-red-100 text-red-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
            </div>

            <div class="min-w-0">
                <h3 id="delete-modal-title"
                    class="text-lg font-semibold text-gray-900">
                    Hapus Data
                </h3>

                <p id="delete-modal-message"
                    class="mt-1 text-sm text-gray-500">
                    Yakin ingin menghapus
                    <span id="delete-target-name"
                        class="font-semibold text-gray-800">data ini</span>?
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>

        </div>

        <div class="flex flex-col-reverse gap-3 mt-6 sm:flex-row sm:justify-end">

            <button type="button" id="delete-cancel"
                class="px-5 py-2.5 text-sm font-medium text-gray-700
                bg-gray-100 rounded-lg hover:bg-gray-200">
                Batal
            </button>

            <button type="button" id="delete-confirm"
                class="px-5 py-2.5 text-sm font-medium text-white
                rounded-lg bg-red-600 hover:bg-red-700">
                Ya, Hapus
            </button>

        </div>

    </div>

</div>

@pushOnce('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('delete-modal');
            const titleEl = document.getElementById('delete-modal-title');
            const messageEl = document.getElementById('delete-modal-message');
            const targetName = document.getElementById('delete-target-name');
            const iconEl = document.getElementById('delete-modal-icon');
            const confirmButton = document.getElementById('delete-confirm');
            const cancelButton = document.getElementById('delete-cancel');

            const CONFIRM_BUTTON_BASE =
                'px-5 py-2.5 text-sm font-medium text-white rounded-lg';

            const CONFIRM_VARIANTS = {
                danger: 'bg-red-600 hover:bg-red-700',
                warning: 'bg-orange-600 hover:bg-orange-700',
                primary: 'bg-blue-700 hover:bg-blue-800',
            };

            const ICON_VARIANTS = {
                danger: 'bg-red-100 text-red-600',
                warning: 'bg-orange-100 text-orange-600',
                primary: 'bg-blue-100 text-blue-600',
            };

            let pendingForm = null;

            const isDeleteForm = (form) =>
                form.classList.contains('js-delete-form');

            const openModal = (form) => {
                pendingForm = form;

                const data = form.dataset;
                const name = data.name || 'data ini';
                const variant = CONFIRM_VARIANTS[data.confirmVariant]
                    ? data.confirmVariant
                    : (isDeleteForm(form) ? 'danger' : 'warning');

                if (isDeleteForm(form)) {
                    // Kompatibilitas form hapus lama: js-delete-form + data-name
                    titleEl.textContent = data.confirmTitle || 'Hapus Data';
                    targetName.textContent = name;

                    if (data.confirmMessage) {
                        messageEl.textContent = data.confirmMessage;
                    } else {
                        messageEl.innerHTML =
                            'Yakin ingin menghapus ' +
                            '<span class="font-semibold text-gray-800"></span>?' +
                            ' Tindakan ini tidak dapat dibatalkan.';
                        messageEl.querySelector('span').textContent = name;
                    }

                    confirmButton.textContent =
                        data.confirmLabel || 'Ya, Hapus';
                } else {
                    // Form konfirmasi generik: js-confirm-form + data-confirm-*
                    titleEl.textContent = data.confirmTitle || 'Konfirmasi';
                    messageEl.textContent = data.confirmMessage
                        || 'Yakin ingin melanjutkan tindakan ini?';
                    confirmButton.textContent = data.confirmLabel || 'Ya';
                }

                confirmButton.className =
                    CONFIRM_BUTTON_BASE + ' ' + CONFIRM_VARIANTS[variant];

                iconEl.className = 'flex items-center justify-center w-11 h-11 ' +
                    'rounded-full shrink-0 ' + ICON_VARIANTS[variant];

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            };

            const closeModal = () => {
                pendingForm = null;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            document
                .querySelectorAll('form.js-confirm-form, form.js-delete-form')
                .forEach((form) => {
                    form.addEventListener('submit', function (event) {
                        event.preventDefault();
                        openModal(form);
                    });
                });

            confirmButton.addEventListener('click', function () {
                if (pendingForm) {
                    const form = pendingForm;
                    closeModal();
                    form.submit();
                }
            });

            cancelButton.addEventListener('click', closeModal);

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });
        });
    </script>
@endPushOnce
