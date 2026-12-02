@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Keranjang Belanja</h2>
        <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Lanjut Pilih Preset
        </a>
    </div>

    {{-- Alert Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (count($cart) > 0)
        <div class="row g-4">
            {{-- Daftar Item Keranjang --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Preset</th>
                                        <th>Harga</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cart as $id => $item)
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    @if (!empty($item['cover']))
                                                        <img src="{{ asset('storage/' . $item['cover']) }}" 
                                                             alt="{{ $item['title'] }}" 
                                                             class="rounded object-fit-cover" 
                                                             style="width: 64px; height: 64px;">
                                                    @else
                                                        <div class="bg-secondary-subtle rounded d-flex align-items-center justify-content-center" 
                                                             style="width: 64px; height: 64px;">
                                                            <small class="text-muted">No Img</small>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <h6 class="fw-semibold mb-1">
                                                            <a href="{{ url('/products/' . ($item['slug'] ?? $id)) }}" class="text-decoration-none text-dark">
                                                                {{ $item['title'] }}
                                                            </a>
                                                        </h6>
                                                        <span class="badge bg-light text-secondary border">Digital Download</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fw-medium">
                                                Rp {{ number_format($item['price'], 0, ',', '.') }}
                                            </td>
                                            <td class="text-end pe-4">
                                                <form action="{{ route('cart.remove', $id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus dari keranjang">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Pembayaran --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Preset ({{ count($cart) }} item)</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        
                        <hr class="my-3">
                        
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold">Total Tagihan</span>
                            <span class="fs-5 fw-bold text-primary">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>

                        @auth
                            <a href="{{ route('checkout.create') }}" class="btn btn-primary w-100 py-2 fw-semibold">
                                Lanjut ke Checkout
                            </a>
                        @else
                            <div class="alert alert-warning small mb-3">
                                Silakan login terlebih dahulu agar preset yang Anda beli otomatis tersimpan di akun Anda.
                            </div>
                            <a href="{{ route('login') }}" class="btn btn-primary w-100 py-2 fw-semibold">
                                Login untuk Checkout
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- State Jika Keranjang Kosong --}}
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <h5 class="fw-bold mb-2">Keranjang belanja Anda masih kosong</h5>
                <p class="text-muted mb-4">Pilih beberapa preset favorit Anda untuk dibeli dalam satu kali transaksi.</p>
                <a href="{{ url('/') }}" class="btn btn-primary px-4">
                    Jelajahi Katalog Preset
                </a>
            </div>
        </div>
    @endif
</div>
@endsection