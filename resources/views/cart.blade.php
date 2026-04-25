<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - UMKM Food</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Arial', sans-serif;
        }
        .navbar {
            background: rgba(0, 0, 0, 0.8) !important;
            backdrop-filter: blur(10px);
        }
        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card-img-top {
            height: 150px;
            object-fit: cover;
        }
        .btn-success, .btn-primary {
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-success:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
        }
        .total-card {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            border-radius: 15px;
        }
        .empty-cart {
            text-align: center;
            padding: 50px 20px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            margin: 50px 0;
        }
        .footer {
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 20px 0;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <a href="/" class="navbar-brand"><i class="fas fa-utensils"></i> UMKM Food</a>
    <a href="/cart" class="btn btn-warning"><i class="fas fa-shopping-cart"></i> Keranjang</a>
</nav>

<div class="container mt-5">
    <h2 class="text-center mb-4 text-white"><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h2>

    @if(session('cart'))
        @php
            $menuImages = [
                'Nasi Goreng' => 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                'Mie Ayam' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                'Ayam Geprek' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                'Bakso' => 'https://images.unsplash.com/photo-1584270354949-5391b2dc72fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                'Sate Ayam' => 'https://images.unsplash.com/photo-1553163147-622ab57e4b00?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                'Es Teh' => 'https://images.unsplash.com/photo-1560862515-2bfd80b6fc3c?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                'Jus Alpukat' => 'https://images.unsplash.com/photo-1528825871115-3581a5387919?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                'Kopi Hitam' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
            ];
        @endphp
        <div class="row">
            @php $total = 0; @endphp
            @foreach(session('cart') as $id => $item)
                @php $imageUrl = $menuImages[$item['nama']] ?? 'https://images.unsplash.com/photo-1499028344343-cd173ffc68a9?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'; @endphp
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100">
                        <img src="{{ $imageUrl }}" class="card-img-top" alt="{{ $item['nama'] }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $item['nama'] }}</h5>
                            <p class="card-text">
                                <strong>Jumlah:</strong> {{ $item['qty'] }}<br>
                                <strong>Harga Satuan:</strong> Rp {{ number_format($item['harga'], 0, ',', '.') }}<br>
                                <strong>Subtotal:</strong> Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>
                @php $total += $item['harga'] * $item['qty']; @endphp
            @endforeach
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card total-card text-center p-4">
                    <h4 class="mb-3"><i class="fas fa-calculator"></i> Ringkasan Pesanan</h4>
                    <h3 class="mb-3">Total: Rp {{ number_format($total, 0, ',', '.') }}</h3>
                    <a href="/checkout" class="btn btn-light btn-lg"><i class="fas fa-credit-card"></i> Lanjut ke Checkout</a>
                </div>
            </div>
        </div>
    @else
        <div class="empty-cart">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
            <h3>Keranjang Kosong</h3>
            <p>Yuk, isi keranjangmu dengan makanan lezat dari UMKM Food!</p>
            <a href="/" class="btn btn-primary btn-lg"><i class="fas fa-utensils"></i> Belanja Sekarang</a>
        </div>
    @endif
</div>

<footer class="footer">
    <div class="container text-center">
        <p>&copy; 2026 UMKM Food. Dibuat dengan ❤️ untuk mendukung UMKM lokal.</p>
        <p><i class="fas fa-phone"></i> Hubungi kami: +62 123 456 7890</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>