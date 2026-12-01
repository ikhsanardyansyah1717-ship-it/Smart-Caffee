@extends('layouts.customer')

@section('title', 'Ketentuan Layanan - Quattro Coffee')

@section('content')
<main class="app-container favorites-page privacy-page privacy-policy-page">
    <header class="favorites-page-header">
        <a class="favorites-back" href="{{ route('customer.profile') }}" aria-label="Kembali ke Profil">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        </a>
        <h1>Ketentuan Layanan</h1>
        <span aria-hidden="true"></span>
    </header>

    @php
        $termsSections = collect(preg_split('/\R\s*\R/', trim($termsOfService)) ?: [])
            ->map(fn ($section) => trim($section))
            ->filter()
            ->values();
    @endphp

    <section class="privacy-brand-hero" aria-labelledby="terms-brand-title">
        <div class="privacy-brand-hero__inner">
            <div class="privacy-brand-lockup">
                <span class="privacy-brand-lockup__icon"><i class="fa-solid fa-mug-hot" aria-hidden="true"></i></span>
                <span><strong>QUATTRO</strong><small>COFFEE</small></span>
            </div>
            <span class="privacy-brand-hero__eyebrow">LAYANAN PELANGGAN</span>
            <h2 id="terms-brand-title">Ketentuan Layanan</h2>
            <p>Ketentuan sederhana agar pengalaman memesan dan menikmati Quattro Coffee tetap nyaman bagi semua.</p>
            <a class="privacy-start-button" href="{{ route('customer.home') }}">Lihat Menu <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </section>

    <article class="privacy-document">
        <div class="privacy-document__meta">
            <i class="fa-regular fa-calendar" aria-hidden="true"></i>
            @if($termsOfServiceUpdatedAt)
                Terakhir diperbarui {{ \Illuminate\Support\Carbon::parse($termsOfServiceUpdatedAt)->format('d/m/Y') }}
            @else
                Ketentuan layanan Quattro Coffee
            @endif
        </div>
        <p class="privacy-document__intro">Ketentuan ini berlaku saat kamu menggunakan menu, melakukan pemesanan, dan berinteraksi dengan layanan Quattro Coffee.</p>

        <div class="privacy-accordion-list">
            @forelse($termsSections as $index => $section)
                @php
                    $parts = preg_split('/:\s*/u', $section, 2);
                    $hasLabel = count($parts) > 1 && mb_strlen($parts[0]) <= 80;
                    $sectionTitle = $hasLabel ? trim($parts[0]) : 'Ketentuan ' . str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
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
                <p class="privacy-document__empty">Belum ada ketentuan layanan tambahan.</p>
            @endforelse
        </div>

        <aside class="privacy-help">
            <span class="privacy-help__icon"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
            <div>
                <strong>Ingin tahu tentang penggunaan data?</strong>
                <p>Baca Kebijakan Privasi untuk mengetahui bagaimana Quattro Coffee mengelola informasi pelanggan.</p>
            </div>
        </aside>

        <footer class="privacy-document__footer">
            <a href="{{ route('customer.privacy') }}">Kebijakan Privasi <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <span>© Quattro Coffee</span>
        </footer>
    </article>
</main>
@endsection