@extends('layouts.customer')

@section('title', 'Kebijakan Privasi - Quattro Coffee')

@section('content')
<main class="app-container favorites-page privacy-page privacy-policy-page">
    <header class="favorites-page-header">
        <a class="favorites-back" href="{{ route('customer.profile') }}" aria-label="Kembali ke Profil">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        </a>
        <h1>Kebijakan Privasi</h1>
        <span aria-hidden="true"></span>
    </header>

    @php
        $privacySections = collect(preg_split('/\R\s*\R/', trim($privacyPolicy)) ?: [])
            ->map(fn ($section) => trim($section))
            ->filter()
            ->values();
        $privacyIntro = $privacySections->shift() ?? 'Kami menggunakan informasi seperlunya untuk melayani pesanan Quattro Coffee.';
    @endphp

    <section class="privacy-brand-hero" aria-labelledby="privacy-brand-title">
        <div class="privacy-brand-hero__inner">
            <div class="privacy-brand-lockup">
                <span class="privacy-brand-lockup__icon"><i class="fa-solid fa-mug-hot" aria-hidden="true"></i></span>
                <span><strong>QUATTRO</strong><small>COFFEE</small></span>
            </div>
            <span class="privacy-brand-hero__eyebrow">PRIVASI PELANGGAN</span>
            <h2 id="privacy-brand-title">Kebijakan Privasi</h2>
            <p>Kepercayaanmu penting. Kami menjaga informasi yang kamu bagikan saat menikmati layanan Quattro Coffee.</p>
            <a class="privacy-start-button" href="{{ route('customer.home') }}">Lihat Menu <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </section>

    <article class="privacy-document">
        <div class="privacy-document__meta">
            <i class="fa-regular fa-calendar" aria-hidden="true"></i>
            @if($privacyPolicyUpdatedAt)
                Terakhir diperbarui {{ \Illuminate\Support\Carbon::parse($privacyPolicyUpdatedAt)->format('d/m/Y') }}
            @else
                Informasi privasi pelanggan Quattro Coffee
            @endif
        </div>
        <p class="privacy-document__intro">{{ $privacyIntro }}</p>

        <div class="privacy-accordion-list">
            @forelse($privacySections as $index => $section)
                @php
                    $parts = preg_split('/:\s*/u', $section, 2);
                    $hasLabel = count($parts) > 1 && mb_strlen($parts[0]) <= 80;
                    $sectionTitle = $hasLabel ? trim($parts[0]) : 'Informasi privasi ' . str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                    $sectionBody = $hasLabel ? trim($parts[1]) : $section;
                @endphp
                <details class="privacy-accordion" @if($index === 0) open @endif>
                    <summary>
                        <span>{{ $sectionTitle }}</span>
                        <span class="privacy-accordion__toggle" aria-hidden="true"></span>
                    </summary>
                    <div class="privacy-accordion__body">{!! nl2br(e($sectionBody)) !!}</div>
                </details>
            @empty
                <p class="privacy-document__empty">Belum ada bagian kebijakan tambahan.</p>
            @endforelse
        </div>

        <aside class="privacy-help">
            <span class="privacy-help__icon"><i class="fa-regular fa-message" aria-hidden="true"></i></span>
            <div>
                <strong>Ada pertanyaan tentang privasi?</strong>
                <p>Silakan tanyakan langsung kepada tim Quattro Coffee di kedai.</p>
            </div>
        </aside>

        <footer class="privacy-document__footer">
            <a href="{{ route('customer.terms') }}">Ketentuan Layanan <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <span>© Quattro Coffee</span>
        </footer>
    </article>
</main>
@endsection
