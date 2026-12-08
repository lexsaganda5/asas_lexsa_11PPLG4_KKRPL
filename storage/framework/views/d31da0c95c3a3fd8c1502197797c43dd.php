<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Jurusan PPLG</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #123b70;
        }

        .navbar-brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .hero {
            background: linear-gradient(120deg, #123b70, #2878c7);
            color: white;
            padding: 55px 35px;
            border-radius: 15px;
        }

        .section-title {
            color: #123b70;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .content-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }

        .content-card:hover {
            transform: translateY(-5px);
        }

        .foto-jurusan {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 15px;
        }

        footer {
            background-color: #123b70;
            color: white;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <a class="navbar-brand fw-bold d-flex align-items-center" href="/dashboard">
                <img src="<?php echo e(asset('assets/logosmk.png')); ?>" class="me-2" alt="Logo Sekolah">
                <span>SMKN 4 TASIKMALAYA</span>
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menu">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link active" href="/dashboard">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/guru">Data Guru</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/about">About</a>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <form action="<?php echo e(route('logout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>

                            <button class="btn btn-light btn-sm" type="submit">
                                Logout
                            </button>
                        </form>
                    </li>

                </ul>
            </div>
        </div>
    </nav>


    <!-- DASHBOARD -->
    <div class="container mt-5">

        <!-- SAMBUTAN -->
        <div class="hero mb-5">

            <h1 class="fw-bold">
                Profil Jurusan PPLG
            </h1>

            <p class="fs-5 mt-3">
                Pengembangan Perangkat Lunak dan Gim
            </p>

            <p>
                Mengenal lebih dekat jurusan PPLG dan lingkungan pembelajarannya.
            </p>

        </div>


        <!-- FOTO JURUSAN -->
        <div class="row g-4 mb-5">

            <div class="col-md-6">
                <img src="<?php echo e(asset('assets/logojurusan.png')); ?>"
                    class="foto-jurusan"
                    style="object-fit:contain; background:white;"
                    alt="Logo Jurusan PPLG">
            </div>

            <div class="col-md-6">
                <img src="<?php echo e(asset('assets/kegiatanrpl.jpg')); ?>"
                    class="foto-jurusan"
                    alt="Kegiatan Siswa PPLG">
            </div>

        </div>

        <!-- VISI DAN MISI -->
<section class="mb-5">
    <h2 class="section-title">Visi dan Misi</h2>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card content-card shadow-sm p-4 h-100">
                <div class="text-center mb-3">
                    <span style="font-size: 45px;">🎯</span>
                </div>
                <h4 class="text-primary fw-bold text-center">Visi</h4>
                <p class="text-center">
                    Menjadi jurusan yang menghasilkan peserta didik kreatif,
                    terampil, dan kompeten dalam bidang teknologi informasi.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card content-card shadow-sm p-4 h-100">
                <div class="text-center mb-3">
                    <span style="font-size: 45px;">🚀</span>
                </div>
                <h4 class="text-primary fw-bold text-center">Misi</h4>
                <ul>
                    <li>Meningkatkan kemampuan pemrograman.</li>
                    <li>Mengembangkan kreativitas siswa.</li>
                    <li>Meningkatkan keterampilan teknologi.</li>
                    <li>Mempersiapkan siswa menghadapi dunia kerja.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

       <!-- KOMPETENSI -->
<section class="mb-5">
    <h2 class="section-title">Kompetensi Keahlian</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card content-card shadow-sm p-4 h-100 text-center">
                <div style="font-size: 45px;">💻</div>
                <h5 class="fw-bold text-primary mt-3">Pemrograman</h5>
                <p>Belajar membuat program dan aplikasi komputer.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card content-card shadow-sm p-4 h-100 text-center">
                <div style="font-size: 45px;">🌐</div>
                <h5 class="fw-bold text-primary mt-3">Pengembangan Website</h5>
                <p>Belajar membuat dan mengembangkan website.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card content-card shadow-sm p-4 h-100 text-center">
                <div style="font-size: 45px;">🎮</div>
                <h5 class="fw-bold text-primary mt-3">Pengembangan Gim</h5>
                <p>Belajar membuat dan mengembangkan gim.</p>
            </div>
        </div>
    </div>
</section>

    <!-- FASILITAS -->
<section class="mb-5">
    <h2 class="section-title">Fasilitas Laboratorium</h2>

    <div class="card content-card shadow-sm p-4">
        <div class="text-center">
            <div style="font-size: 45px;">🖥️</div>
            <h4 class="text-primary fw-bold mt-3">Laboratorium Komputer</h4>
            <p>
                Laboratorium komputer digunakan siswa PPLG untuk
                praktik pemrograman, membuat website, dan mengembangkan gim.
            </p>
        </div>
    </div>
</section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html><?php /**PATH C:\Users\user\web_jurusan\resources\views/portofolio/dashboard.blade.php ENDPATH**/ ?>