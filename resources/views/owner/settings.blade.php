@extends('layouts.owner')

@section('title', 'Pengaturan - Quattro Coffee')

@section('content')
<div class="owner-settings-page">
    <header class="owner-settings-header">
        <div>
            <span class="owner-settings-eyebrow">PREFERENSI TOKO</span>
            <h1>Pengaturan website</h1>
            <p>Atur informasi pembayaran dan dokumen yang ditampilkan kepada pelanggan.</p>
        </div>
    </header>

    @if(session('success'))
        <div class="owner-settings-flash" role="status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>{{ session('success') }}</div>
    @endif

    <section class="owner-setting-section" aria-labelledby="bank-settings-title">
        <div class="owner-setting-section__heading">
            <span class="owner-setting-section__icon"><i class="fa-solid fa-building-columns" aria-hidden="true"></i></span>
            <div>
                <h2 id="bank-settings-title">Rekening transfer</h2>
                <p>Rekening ini ditampilkan kepada pelanggan saat memilih pembayaran transfer.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('owner.settings.update') }}" class="owner-bank-form">
            @csrf
            @method('PUT')
            <div class="owner-bank-list" id="bank-account-list">
                @foreach(old('bank_accounts', $bankAccounts ?: [['id' => '', 'bank_name' => '', 'bank_account_number' => '', 'bank_account_holder' => '']]) as $index => $account)
                    <article class="owner-bank-row">
                        <input type="hidden" name="bank_accounts[{{ $index }}][id]" value="{{ $account['id'] ?? '' }}">
                        <div class="owner-bank-row__header">
                            <strong>Rekening <span class="bank-account-number">{{ $loop->iteration }}</span></strong>
                            <button type="button" class="owner-bank-remove bank-account-remove" aria-label="Hapus rekening {{ $loop->iteration }}"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                        </div>
                        <div class="owner-bank-fields">
                            <label>Nama bank<input name="bank_accounts[{{ $index }}][bank_name]" value="{{ $account['bank_name'] ?? '' }}" placeholder="Contoh: BCA" required maxlength="80"></label>
                            <label>Nomor rekening<input name="bank_accounts[{{ $index }}][bank_account_number]" value="{{ $account['bank_account_number'] ?? '' }}" placeholder="Masukkan nomor rekening" required maxlength="40" inputmode="numeric" pattern="[0-9]+"></label>
                            <label>Nama pemilik rekening<input name="bank_accounts[{{ $index }}][bank_account_holder]" value="{{ $account['bank_account_holder'] ?? '' }}" placeholder="Sesuai nama di rekening" required maxlength="120"></label>
                        </div>
                    </article>
                @endforeach
            </div>

            @error('bank_accounts')<p class="owner-settings-error">{{ $message }}</p>@enderror
            @foreach($errors->get('bank_accounts.*') as $messages)
                @foreach($messages as $message)<p class="owner-settings-error">{{ $message }}</p>@endforeach
            @endforeach

            <div class="owner-bank-actions">
                <button class="owner-setting-secondary" id="add-bank-account" type="button"><i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah rekening</button>
                <button class="owner-setting-primary" type="submit"><i class="fa-regular fa-floppy-disk" aria-hidden="true"></i> Simpan rekening</button>
            </div>
        </form>
    </section>

    <section class="owner-setting-section owner-legal-section" aria-labelledby="legal-settings-title" data-active-document="{{ $errors->has('terms_of_service') || session('active_document') === 'terms' ? 'terms' : 'privacy' }}">
        <div class="owner-setting-section__heading">
            <span class="owner-setting-section__icon owner-setting-section__icon--legal"><i class="fa-solid fa-file-shield" aria-hidden="true"></i></span>
            <div>
                <h2 id="legal-settings-title">Dokumen pelanggan</h2>
                <p>Perbarui isi dokumen dan lihat pratinjau sebelum menyimpannya.</p>
            </div>
        </div>

        <div class="owner-legal-tabs" role="tablist" aria-label="Pilih dokumen untuk diedit">
            <button type="button" class="owner-legal-tab" id="privacy-tab" role="tab" aria-controls="privacy-panel" data-document-tab="privacy">Kebijakan Privasi</button>
            <button type="button" class="owner-legal-tab" id="terms-tab" role="tab" aria-controls="terms-panel" data-document-tab="terms">Ketentuan Layanan</button>
        </div>

        <div class="owner-legal-panel" id="privacy-panel" role="tabpanel" aria-labelledby="privacy-tab" data-document-panel="privacy">
            <form method="POST" action="{{ route('owner.settings.privacy-policy.update') }}" class="owner-legal-form">
                @csrf
                @method('PUT')
                <div class="owner-legal-editor">
                    <div class="owner-legal-editor__label"><label for="privacy-policy">Isi Kebijakan Privasi</label><p>Tulis dengan jelas data apa yang digunakan dan untuk tujuan apa.</p></div>
                    <textarea id="privacy-policy" name="privacy_policy" required maxlength="20000" placeholder="Tuliskan Kebijakan Privasi Quattro Coffee">{{ old('privacy_policy', $privacyPolicy) }}</textarea>
                    @error('privacy_policy')<p class="owner-settings-error">{{ $message }}</p>@enderror
                    <div class="owner-legal-editor__meta"><span>Pisahkan tiap bagian dengan satu baris kosong.</span><span><b id="privacy-char-count">0</b> / 20.000</span></div>
                    <button class="owner-setting-primary" type="submit"><i class="fa-regular fa-floppy-disk" aria-hidden="true"></i> Simpan Kebijakan Privasi</button>
                </div>
                <aside class="owner-legal-preview" aria-label="Pratinjau Kebijakan Privasi">
                    <div class="owner-legal-preview__header"><span>PRATINJAU PELANGGAN</span><i class="fa-regular fa-eye" aria-hidden="true"></i></div>
                    <div class="owner-legal-preview__document"><strong>Kebijakan Privasi</strong><p>Quattro Coffee</p><div class="owner-legal-preview__body" id="privacy-policy-preview" aria-live="polite"></div></div>
                </aside>
            </form>
        </div>

        <div class="owner-legal-panel" id="terms-panel" role="tabpanel" aria-labelledby="terms-tab" data-document-panel="terms" hidden>
            <form method="POST" action="{{ route('owner.settings.terms-of-service.update') }}" class="owner-legal-form">
                @csrf
                @method('PUT')
                <div class="owner-legal-editor">
                    <div class="owner-legal-editor__label"><label for="terms-of-service">Isi Ketentuan Layanan</label><p>Jelaskan aturan pemesanan, pembayaran, perubahan pesanan, dan ulasan.</p></div>
                    <textarea id="terms-of-service" name="terms_of_service" required maxlength="20000" placeholder="Tuliskan Ketentuan Layanan Quattro Coffee">{{ old('terms_of_service', $termsOfService) }}</textarea>
                    @error('terms_of_service')<p class="owner-settings-error">{{ $message }}</p>@enderror
                    <div class="owner-legal-editor__meta"><span>Pisahkan tiap bagian dengan satu baris kosong.</span><span><b id="terms-char-count">0</b> / 20.000</span></div>
                    <button class="owner-setting-primary" type="submit"><i class="fa-regular fa-floppy-disk" aria-hidden="true"></i> Simpan Ketentuan Layanan</button>
                </div>
                <aside class="owner-legal-preview" aria-label="Pratinjau Ketentuan Layanan">
                    <div class="owner-legal-preview__header"><span>PRATINJAU PELANGGAN</span><i class="fa-regular fa-eye" aria-hidden="true"></i></div>
                    <div class="owner-legal-preview__document"><strong>Ketentuan Layanan</strong><p>Quattro Coffee</p><div class="owner-legal-preview__body" id="terms-of-service-preview" aria-live="polite"></div></div>
                </aside>
            </form>
        </div>
    </section>
</div>

<script>
(() => {
    const list = document.getElementById('bank-account-list');
    const addButton = document.getElementById('add-bank-account');
    if (list && addButton) {
        const refreshRows = () => {
            [...list.querySelectorAll('.owner-bank-row')].forEach((row, index) => {
                row.querySelector('.bank-account-number').textContent = index + 1;
                row.querySelectorAll('input[name]').forEach(input => {
                    input.name = input.name.replace(/bank_accounts\[\d+\]/, `bank_accounts[${index}]`);
                });
                const remove = row.querySelector('.bank-account-remove');
                remove.disabled = list.children.length === 1;
                remove.setAttribute('aria-label', `Hapus rekening ${index + 1}`);
            });
        };
        addButton.addEventListener('click', () => {
            const index = list.children.length;
            const row = document.createElement('article');
            row.className = 'owner-bank-row';
            row.innerHTML = `<input type="hidden" name="bank_accounts[${index}][id]" value=""><div class="owner-bank-row__header"><strong>Rekening <span class="bank-account-number">${index + 1}</span></strong><button type="button" class="owner-bank-remove bank-account-remove" aria-label="Hapus rekening ${index + 1}"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button></div><div class="owner-bank-fields"><label>Nama bank<input name="bank_accounts[${index}][bank_name]" placeholder="Contoh: BRI" required maxlength="80"></label><label>Nomor rekening<input name="bank_accounts[${index}][bank_account_number]" placeholder="Masukkan nomor rekening" required maxlength="40" inputmode="numeric" pattern="[0-9]+"></label><label>Nama pemilik rekening<input name="bank_accounts[${index}][bank_account_holder]" placeholder="Sesuai nama di rekening" required maxlength="120"></label></div>`;
            list.appendChild(row);
            refreshRows();
            row.querySelector('input[name$="[bank_name]"]').focus();
        });
        list.addEventListener('click', event => {
            const remove = event.target.closest('.bank-account-remove');
            if (remove && list.children.length > 1) {
                remove.closest('.owner-bank-row').remove();
                refreshRows();
            }
        });
        refreshRows();
    }

    const legalSection = document.querySelector('.owner-legal-section');
    const tabs = [...document.querySelectorAll('[data-document-tab]')];
    const panels = [...document.querySelectorAll('[data-document-panel]')];
    const activateDocument = name => {
        tabs.forEach(tab => {
            const active = tab.dataset.documentTab === name;
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
        });
        panels.forEach(panel => { panel.hidden = panel.dataset.documentPanel !== name; });
    };
    tabs.forEach(tab => tab.addEventListener('click', () => activateDocument(tab.dataset.documentTab)));
    activateDocument(legalSection?.dataset.activeDocument || 'privacy');

    [['privacy-policy', 'privacy-char-count', 'privacy-policy-preview'], ['terms-of-service', 'terms-char-count', 'terms-of-service-preview']].forEach(([editorId, counterId, previewId]) => {
        const editor = document.getElementById(editorId);
        const counter = document.getElementById(counterId);
        const preview = document.getElementById(previewId);
        if (!editor || !counter || !preview) return;
        const updateEditor = () => {
            counter.textContent = editor.value.length.toLocaleString('id-ID');
            const paragraphs = editor.value.trim().split(/\r?\n\s*\r?\n/).filter(section => section.trim());
            preview.replaceChildren(...paragraphs.map((section, index) => {
                const card = document.createElement('div');
                card.className = 'owner-legal-preview__section';
                const number = document.createElement('span');
                number.textContent = String(index + 1).padStart(2, '0');
                const text = document.createElement('p');
                text.textContent = section.trim();
                card.append(number, text);
                return card;
            }));
        };
        editor.addEventListener('input', updateEditor);
        updateEditor();
    });
})();
</script>
@endsection
