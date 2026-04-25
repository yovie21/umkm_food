<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM Food - Delicious Meals</title>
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
        .hero-section {
            background: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80') no-repeat center center;
            background-size: cover;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .btn-success {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-success:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        .footer {
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 20px 0;
            margin-top: 50px;
        }
        .menu-description {
            font-size: 0.9em;
            color: #666;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand"><i class="fas fa-utensils"></i> UMKM Food</span>
    <a href="/cart" class="btn btn-warning"><i class="fas fa-shopping-cart"></i> Keranjang</a>
</nav>

<div class="hero-section">
    <div class="text-center">
        <h1 class="display-4">Selamat Datang di UMKM Food</h1>
        <p class="lead">Nikmati hidangan lezat dari UMKM lokal</p>
    </div>
</div>

<div class="container mt-5">
    <h2 class="text-center mb-4 text-white"><i class="fas fa-list"></i> Menu Kami</h2>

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
        @foreach($menus as $menu)
        @php $imageUrl = $menuImages[$menu->nama] ?? 'https://images.unsplash.com/photo-1499028344343-cd173ffc68a9?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'; @endphp
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card h-100">
                <img src="{{ $imageUrl }}" class="card-img-top" alt="{{ $menu->nama }}">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $menu->nama }}</h5>
                    <p class="card-text menu-description">
                        @if(str_contains($menu->nama, 'Nasi'))
                            Nasi goreng spesial dengan bumbu rempah yang kaya rasa.
                        @elseif(str_contains($menu->nama, 'Mie'))
                            Mie ayam gurih dengan topping ayam yang juicy.
                        @elseif(str_contains($menu->nama, 'Ayam'))
                            Ayam geprek crispy dengan sambal pedas yang menggugah selera.
                        @elseif(str_contains($menu->nama, 'Bakso'))
                            Bakso daging sapi kenyal dengan kuah kaldu yang lezat.
                        @elseif(str_contains($menu->nama, 'Sate'))
                            Sate ayam yang empuk dengan bumbu kacang yang gurih.
                        @elseif(str_contains($menu->nama, 'Es Teh'))
                            Teh dingin segar yang menyegarkan.
                        @elseif(str_contains($menu->nama, 'Jus'))
                            Jus alpukat segar dengan tekstur creamy.
                        @elseif(str_contains($menu->nama, 'Kopi'))
                            Kopi hitam pekat yang energik.
                        @else
                            Hidangan lezat siap dinikmati.
                        @endif
                    </p>
                    <p class="card-text fw-bold text-success mt-auto">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                    <a href="/add/{{ $menu->id }}" class="btn btn-success mt-2"><i class="fas fa-plus"></i> Tambah ke Keranjang</a>
                </div>
            </div>
        </div>
        @endforeach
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