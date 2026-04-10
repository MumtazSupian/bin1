<!DOCTYPE html>
<html lang="id">    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syutend Mart. - Kelola Toko Jadi Lebih Mudah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: #fff;
        }
                                     
        .navbar {
            border-bottom: 1px solid #f0f0f0;
        }

        .navbar-brand {
            font-weight: 700;
            color: #1a73e8 !important;
            font-size: 1.2rem;
        }

        .nav-link {
            color: #444 !important;
            font-size: 0.95rem;
        }

        .btn-coba {
            background: #1a73e8;
            color: #fff;
            border-radius: 8px;
            padding: 8px 22px;
            font-size: 0.9rem;
            border: none;
            font-weight: 700;
        }

        .btn-coba:hover {
            background: #1558b0;
            color: #fff;
        }


        .hero {
            padding: 80px 0 60px;
            background: #fff;
        }

        .hero h1 {
            font-size: 2.6rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .hero h1 span {
            color: #1a73e8;
        }

        .hero p {
            color: #666;
            font-size: 1rem;
            line-height: 1.7;
        }

        .btn-mulai {
            background: #1a73e8;
            color: #fff;
            border-radius: 8px;
            padding: 12px 28px;
            font-size: 0.95rem;
            border: none;
            font-weight: 700;
        }

        .btn-mulai:hover {
            background: #1558b0;
            color: #fff;
        }

        .btn-demo {
            border: 1.5px solid #ccc;
            color: #555;
            border-radius: 8px;
            padding: 11px 28px;
            font-size: 0.95rem;
            background: #fff;
            font-weight: 600;
        }

        .btn-demo:hover {
            background: #f5f5f5;
        }


        .mockup-box {
            background: #f8f9fc;
            border-radius: 16px;
            padding: 30px;
            border: 1px solid #e8eaf0;
        }

        .mockup-topbar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .mockup-dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #1a73e8;
        }

        .mockup-bar {
            height: 10px;
            background: #e0e4ef;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .mockup-icons {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .mockup-icon-box {
            flex: 1;
            background: #e8edf8;
            border-radius: 10px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mockup-icon-box i {
            font-size: 1.4rem;
            color: #8899bb;
        }

        .mockup-lines {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .mockup-line {
            height: 9px;
            background: #e0e4ef;
            border-radius: 6px;
        }


        .section-unggulan {
            background: #f8f9fc;
            padding: 70px 0;
        }

        .badge-label {
            font-size: 0.78rem;
            color: #1a73e8;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .feature-card {
            background: #fff;
            border-radius: 14px;
            padding: 30px 24px;
            border: 1px solid #eee;
            height: 100%;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            font-size: 1.3rem;
        }

        .icon-yellow {
            background: #fff7e0;
            color: #f5a623;
        }

        .icon-blue {
            background: #e3eeff;
            color: #1a73e8;
        }

        .icon-green {
            background: #e3f8f0;
            color: #27ae60;
        }


        footer {
            background: #111827;
            color: #d1d5db;
            padding: 50px 0 30px;
        }

        footer h5,
        footer h6 {
            color: #fff;
        }

        footer ul li {
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: #9ca3af;
            cursor: pointer;
        }

        footer ul li:hover {
            color: #fff;
        }

        .footer-brand {
            font-size: 1.2rem;
            font-weight: 700;
            color: #fff;
        }

        .footer-desc {
            font-size: 0.88rem;
            color: #9ca3af;
            line-height: 1.7;
        }

        .social-icon {
            width: 34px;
            height: 34px;
            background: #1f2937;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #d1d5db;
            font-size: 1rem;
            margin-right: 8px;
        }

        .social-icon:hover {
            background: #374151;
            color: #fff;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-grid-fill text-primary me-1"></i> Syutend Mart.
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto gap-3">
                    <li class="nav-item"><a class="nav-link" href="#">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Harga</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Testimoni</a></li>
                </ul>
                <a href="{{ route('login') }}" class="btn btn-coba">Coba Gratis</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-md-6">
                    <h1>
                        Kelola Toko Jadi <br>
                        <span>Lebih Mudah</span> & Cepat
                    </h1>
                    <p class="mt-3">
                        Syutend Mart adalah web kasir modern yang dirancang
                        untuk membantu UMKM hingga bisnis besar mengelola transaksi,
                        stok, dan laporan keuangan dalam satu platform.
                    </p>
                    <div class="d-flex gap-3 mt-4 flex-wrap">
                        <a href="{{ route('login') }}" class="btn btn-mulai">Mulai Sekarang &rarr;</a>
                        <a href="#" class="btn btn-demo">Lihat Demo</a>
                    </div>
                    <div class="mt-3 small text-muted d-flex gap-3">
                        <span><i class="bi bi-check-circle-fill text-success me-1"></i>Tanpa Kartu Kredit</span>
                        <span><i class="bi bi-check-circle-fill text-success me-1"></i>Gratis 14 Hari</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mockup-box">
                        <div class="mockup-topbar">
                            <div class="mockup-dot"></div>
                        </div>
                        <div class="mockup-bar" style="width:60%;"></div>
                        <div class="mockup-bar" style="width:40%;"></div>
                        <div class="mockup-icons mt-3">
                            <div class="mockup-icon-box"><i class="bi bi-person"></i></div>
                            <div class="mockup-icon-box"><i class="bi bi-people"></i></div>
                            <div class="mockup-icon-box"><i class="bi bi-bar-chart"></i></div>
                        </div>
                        <div class="mockup-lines">
                            <div class="mockup-line" style="width:100%;"></div>
                            <div class="mockup-line" style="width:80%;"></div>
                            <div class="mockup-line" style="width:90%;"></div>
                            <div class="mockup-line" style="width:70%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-unggulan">
        <div class="container text-center">
            <p class="badge-label">Keunggulan Kami</p>
            <h3 class="fw-bold mb-5">Mengapa Memilih Syutend Mart?</h3>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card text-start">
                        <div class="feature-icon icon-yellow">
                            <i class="bi bi-lightning-fill"></i>
                        </div>
                        <h6 class="fw-bold">Transaksi Kilat</h6>
                        <p class="text-muted small mb-0">
                            Proses pembayaran kurang dari 5 detik dengan integrasi berbagai metode pembayaran digital.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-start">
                        <div class="feature-icon icon-blue">
                            <i class="bi bi-box-fill"></i>
                        </div>
                        <h6 class="fw-bold">Manajemen Stok</h6>
                        <p class="text-muted small mb-0">
                            Update stok otomatis secara real-time dan notifikasi saat barang mulai menipis.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-start">
                        <div class="feature-icon icon-green">
                            <i class="bi bi-file-earmark-bar-graph-fill"></i>
                        </div>
                        <h6 class="fw-bold">Laporan Akurat</h6>
                        <p class="text-muted small mb-0">
                            Pantau omzet harian hingga bulanan dengan grafik yang mudah dimengerti dari mana saja.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="row g-4 pb-4">
                <div class="col-md-4">
                    <div class="footer-brand mb-2">
                        <i class="bi bi-grid-fill text-primary me-1"></i> Syutend Mart.
                    </div>
                    <p class="footer-desc">
                        Memberdayakan jutaan pengusaha Indonesia dengan teknologi kasir yang handal dan mudah digunakan.
                    </p>
                    <div class="mt-3">
                        <a class="social-icon"><i class="bi bi-facebook"></i></a>
                        <a class="social-icon"><i class="bi bi-instagram"></i></a>
                        <a class="social-icon"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Perusahaan</h6>
                    <ul class="list-unstyled">
                        <li>Tentang Kami</li>
                        <li>Karir</li>
                        <li>Blog</li>
                        <li>Kontak</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Bantuan</h6>
                    <ul class="list-unstyled">
                        <li>Pusat Bantuan</li>
                        <li>Panduan Pengguna</li>
                        <li>Syarat & Ketentuan</li>
                        <li>Kebijakan Privasi</li>
                    </ul>
                </div>
            </div>
            <hr style="border-color:#1f2937;">
            <p class="text-center small" style="color:#6b7280;">© 2026 Syutend Mart. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
