<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Profil Jurusan PPLG</title>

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
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .judul {
            color: #123b70;
            font-weight: bold;
        }

        .about-card {
            border: none;
            border-radius: 15px;
        }

        .foto-pembuat {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid #dbeafe;
        }

        .profil {
            background-color: white;
            border-radius: 15px;
            padding: 30px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="/dashboard">
            <img src="<?php echo e(asset('assets/logosmk.png')); ?>" alt="Logo Sekolah"
            class="me-2">
            <span>SMKN 4 TASIKMALAYA </span>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/dashboard">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/guru">Data Guru</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="/about">About</a>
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

<div class="container mt-5">

    <!-- PROFIL PEMBUAT -->
    <div class="profil shadow-sm text-center mb-4">

        <h2 class="judul mb-4">Tentang Pembuat Website</h2>

        <img src="<?php echo e(asset('assets/lexsa.jpeg')); ?>"
             class="foto-pembuat mb-3"
             alt="Foto Pembuat Website">

        <h3 class="judul">Lexsa Ganda Monica S.N</h3>

        <p class="text-secondary">Siswa XI PPLG 4</p>

        <p>
            Website ini dibuat sebagai media informasi untuk
            memperkenalkan jurusan Pengembangan Perangkat Lunak dan Gim.
        </p>

    </div>

    <!-- TENTANG JURUSAN -->
    <div class="card about-card shadow-sm p-4">

        <h3 class="judul mb-3">Tentang Jurusan PPLG</h3>

        <p>
            PPLG merupakan singkatan dari Pengembangan Perangkat Lunak dan Gim.
            Jurusan ini mempelajari cara membuat, mengembangkan, dan mengelola
            perangkat lunak serta aplikasi.
        </p>

        <h4 class="judul mt-3">Tujuan Jurusan</h4>

        <p>
            Membekali peserta didik dengan pengetahuan dan keterampilan
            di bidang teknologi informasi, pemrograman, dan pengembangan aplikasi.
        </p>

        <h4 class="judul mt-3">Kompetensi yang Dipelajari</h4>

        <ul>
            <li>Pemrograman Web</li>
            <li>Basis Data</li>
            <li>Pemrograman Berorientasi Objek</li>
            <li>Pengembangan Aplikasi</li>
            <li>Pembuatan Gim</li>
        </ul>

        <h4 class="judul mt-3">Sekolah</h4>

        <p>SMKN 4 Tasikmalaya</p>

    </div>

</div>

<footer class="text-center mt-5 py-4 text-secondary">
    &copy; 2026 Profil Jurusan PPLG
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html><?php /**PATH C:\Users\user\web_jurusan\resources\views/portofolio/about.blade.php ENDPATH**/ ?>