@extends('layouts.app')

@section('title', 'Pesanan '.$order->order_number.' — Al Nusha')

@section('content')
    <section class="section confirmation-section"><div class="container confirmation-card">
        <div class="confirmation-icon">✓</div><span class="eyebrow">PESANAN DITERIMA</span><h1>Terima kasih, pesananmu masuk!</h1><p>Simpan nomor pesanan ini. @if($order->payment_method === 'qris')Scan QRIS Al Nusha berikut, lalu kirim bukti pembayaran melalui WhatsApp agar admin dapat memverifikasinya.@else Minta instruksi pembayaran melalui WhatsApp, lalu kirim bukti pembayaran agar admin dapat memverifikasinya.@endif</p>
        <div class="order-number-box"><span>Nomor pesanan</span><strong>{{ $order->order_number }}</strong><span class="status-pill status-{{ $order->status }}">{{ $orderStatusLabel }}</span></div>
        <div class="payment-notice">Metode: {{ $order->payment_method === 'qris' ? 'QRIS' : 'Transfer bank' }}. @if($order->payment_method === 'qris')Gunakan kode QRIS berikut untuk membayar pesanan.@else Detail rekening akan diberikan oleh admin melalui WhatsApp.@endif</div>
        @if($order->payment_method === 'qris' && !$order->is_demo && $order->payment_status !== 'terverifikasi' && $order->status !== 'dibatalkan')
            <div class="payment-qris-details">
                <img class="payment-qris-image" src="{{ asset('images/qris.jpeg') }}" alt="Kode pembayaran QRIS Al Nusha">
                <p>Setelah membayar, kirim bukti pembayaran melalui WhatsApp.</p>
            </div>
        @endif
        <div class="confirmation-items">@foreach($order->items as $item)<div class="summary-line"><span>{{ $item->product_name }} × {{ $item->quantity }}</span><strong>Rp {{ number_format($item->line_total, 0, ',', '.') }}</strong></div>@endforeach
            <div class="summary-line"><span>Estimasi pengiriman</span><strong>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</strong></div><div class="summary-total"><span>Total sementara</span><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></div>
        </div>
        <div class="confirmation-actions"><a class="button button-dark" href="{{ $whatsappPaymentUrl }}" target="_blank" rel="noopener noreferrer">{{ $order->payment_method === 'qris' ? 'Kirim bukti pembayaran via WhatsApp' : 'Minta instruksi & kirim bukti via WhatsApp' }} <span>↗</span></a><a class="back-to-shop" href="{{ route('orders.track') }}">Lacak status pesanan</a><a class="back-to-shop" href="{{ route('home') }}">Kembali ke toko</a></div>
    </div></section>
@endsection
