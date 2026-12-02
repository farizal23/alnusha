@extends('layouts.app')

@section('title', 'Paket Usaha Booth & Gerobak — Al Nusha')

@section('content')
    <div class="package-page">
        <section class="package-intro">
            <div class="container">
                <div class="breadcrumbs"><a href="{{ route('home') }}">Beranda</a><span>/</span><span>Paket usaha</span></div>
                <span class="eyebrow">PELUANG USAHA AL NUSHA</span>
                <h1>Mulai jualan dimsum, <em>pilih paketmu.</em></h1>
                <p>Pilih booth portable atau gerobak kontainer untuk memulai usaha dengan produk dimsum Al Nusha.</p>
            </div>
        </section>

        <section class="container package-offers" aria-label="Pilihan paket usaha">
            <article class="package-offer-card">
                <div class="package-offer-image">
                    <img src="{{ asset('images/booth.png') }}" alt="Booth portable Al Nusha untuk berjualan dimsum" width="599" height="749" loading="eager" decoding="async">
                </div>
                <div class="package-offer-content">
                    <span class="package-label">PAKET BOOTH PORTABLE</span>
                    <div class="package-price">
                        <strong>Rp 5.000.000</strong>
                        <span>modal investasi</span>
                    </div>
                    <p class="package-description">Cocok untuk lapak di depan minimarket, kampus, sekolah, dan area keramaian.</p>
                    <h2>Isi paket</h2>
                    <ul class="package-includes">
                        <li>Booth portable</li>
                        <li>Spanduk dan banner promosi</li>
                        <li>Peralatan dan perlengkapan jualan</li>
                        <li>Bahan baku awal 100 pcs dimsum</li>
                        <li class="package-bonus">Bonus materi promosi media sosial</li>
                        <li class="package-bonus">Bonus sample produk</li>
                    </ul>
                    <a class="button button-dark" href="{{ route('contact') }}">Tanya paket booth <span>↗</span></a>
                </div>
            </article>

            <article class="package-offer-card">
                <div class="package-offer-image">
                    <img src="{{ asset('images/gerobak.png') }}" alt="Gerobak kontainer Al Nusha untuk berjualan dimsum" width="807" height="905" loading="eager" decoding="async">
                </div>
                <div class="package-offer-content">
                    <span class="package-label">PAKET GEROBAK KONTAINER</span>
                    <div class="package-price package-price-promo">
                        <div>
                            <span class="package-original-price">Rp 25.000.000</span>
                            <strong>Rp 15.000.000</strong>
                        </div>
                        <span class="package-promo-label">HARGA PROMO</span>
                    </div>
                    <p class="package-description">Paket franchise untuk memulai usaha dimsum dengan gerobak kontainer dan bahan baku awal.</p>
                    <h2>Isi paket</h2>
                    <ul class="package-includes">
                        <li>Franchise gerobak kontainer dan bahan baku awal</li>
                        <li>Gerobak kontainer, spanduk, dan banner</li>
                        <li>Peralatan, perlengkapan, dan bahan baku 200 pcs</li>
                        <li>HPP dimsum rata-rata Rp 2.750/pcs</li>
                    </ul>
                    <a class="button button-dark" href="{{ route('contact') }}">Tanya paket gerobak <span>↗</span></a>
                </div>
            </article>
        </section>

        <section class="package-requirements">
            <div class="container package-requirements-grid">
                <article class="package-requirements-card">
                    <span class="eyebrow">SEBELUM BERGABUNG</span>
                    <h2>Syarat calon mitra</h2>
                    <ul>
                        <li>KTP dan lokasi jualan yang jelas</li>
                        <li>Modal Rp 5.000.000 (Paket Booth)</li>
                        <li>Ikut standar produk, harga, dan SOP</li>
                        <li>Tanda tangan perjanjian kemitraan</li>
                    </ul>
                </article>
                <article class="package-requirements-card">
                    <span class="eyebrow">LANGKAH BERGABUNG</span>
                    <h2>Cara daftar</h2>
                    <ol>
                        <li>Konsultasi &amp; survei lokasi</li>
                        <li>Konfirmasi paket kemitraan</li>
                        <li>Pengiriman booth &amp; bahan baku</li>
                        <li>Training &amp; mulai berjualan</li>
                    </ol>
                </article>
            </div>
        </section>

        <section class="package-menu-section">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow">PILIHAN MENU</span>
                        <h2>Produk dimsum Al Nusha</h2>
                        <p>Pilihan produk yang bisa kamu tawarkan kepada pelanggan.</p>
                    </div>
                </div>
                <div class="package-menu-grid">
                    <article class="package-menu-card"><span>01</span><h3>Siomay</h3></article>
                    <article class="package-menu-card"><span>02</span><h3>Bapao</h3></article>
                    <article class="package-menu-card"><span>03</span><h3>Ekado</h3></article>
                    <article class="package-menu-card"><span>04</span><h3>Siomay Mercon</h3></article>
                    <article class="package-menu-card"><span>05</span><h3>Kwotie</h3></article>
                    <article class="package-menu-card"><span>06</span><h3>Lumpia Kulit Tahu</h3></article>
                </div>
            </div>
        </section>

        <section class="package-contact">
            <div class="container package-contact-inner">
                <div>
                    <span class="eyebrow">SIAP MULAI?</span>
                    <h2>Yuk, ngobrol soal paket yang cocok untukmu.</h2>
                    <p>Hubungi tim Al Nusha untuk informasi dan konsultasi paket usaha.</p>
                </div>
                <a class="button button-light" href="{{ route('contact') }}">Hubungi Al Nusha <span>↗</span></a>
            </div>
        </section>
    </div>
@endsection
