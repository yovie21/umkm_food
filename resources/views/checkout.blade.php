<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - UMKM Food</title>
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
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #ddd;
            transition: border-color 0.3s ease;
        }
        .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
        .btn-success {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-size: 1.1em;
            transition: all 0.3s ease;
        }
        .btn-success:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        .order-summary {
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            border-radius: 15px;
            padding: 20px;
        }
        .footer {
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 20px 0;
            margin-top: 50px;
        }
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ddd;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-weight: bold;
        }
        .step.active {
            background: #28a745;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <a href="/" class="navbar-brand"><i class="fas fa-utensils"></i> UMKM Food</a>
    <a href="/cart" class="btn btn-warning"><i class="fas fa-shopping-cart"></i> Keranjang</a>
</nav>

<div class="container mt-5">
    <div class="step-indicator">
        <div class="step active">1</div>
        <div class="step active">2</div>
        <div class="step">3</div>
    </div>

    <h2 class="text-center mb-4 text-white"><i class="fas fa-credit-card"></i> Checkout</h2>

    <div class="row">
        <div class="col-lg-8">
            <div class="card p-4 mb-4">
                <h4 class="mb-3"><i class="fas fa-user"></i> Informasi Pengiriman</h4>
                <form method="POST" action="/checkout">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="telepon" class="form-label">Nomor Telepon</label>
                            <input type="tel" id="telepon" name="telepon" class="form-control" placeholder="Masukkan nomor telepon" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap pengiriman" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan Tambahan (Opsional)</label>
                        <textarea id="catatan" name="catatan" class="form-control" rows="2" placeholder="Catatan khusus untuk pesanan"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg w-100"><i class="fas fa-paper-plane"></i> Pesan Sekarang</button>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-4 order-summary">
                <h4 class="mb-3"><i class="fas fa-list"></i> Ringkasan Pesanan</h4>
                @if(session('cart'))
                    @php $total = 0; @endphp
                    @foreach(session('cart') as $id => $item)
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $item['nama'] }} ({{ $item['qty'] }})</span>
                            <span>Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</span>
                        </div>
                        @php $total += $item['harga'] * $item['qty']; @endphp
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                @else
                    <p class="text-muted">Keranjang kosong</p>
                @endif
            </div>
        </div>
    </div>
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