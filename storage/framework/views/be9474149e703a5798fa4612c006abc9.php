<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - Profil Jurusan PPLG</title>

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

        .card-guru {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s;
        }

        .card-guru:hover {
            transform: translateY(-5px);
        }

        .foto-guru {
            width: 100%;
            height: 280px;
            object-fit: contain;
            background-color: white;
            padding: 10px;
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
                    <a class="nav-link active" href="/guru">Data Guru</a>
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

<!-- DATA GURU -->
<div class="container mt-5">

    <h2 class="judul mb-2">Data Guru Jurusan PPLG</h2>

    <p class="text-secondary mb-4">
        Daftar tenaga pendidik jurusan Pengembangan Perangkat Lunak dan Gim.
    </p>

    <div class="row g-4">

        <!-- GURU 1 -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-guru shadow-sm h-100">
                <img src="<?php echo e(asset('assets/avataaars (1).png')); ?>"
                     class="foto-guru" alt="Foto Guru 1">

                <div class="card-body text-center">
                    <h5 class="fw-bold text-primary">Ibu Suminar</h5>
                    <p>Basis Data</p>
                </div>
            </div>
        </div>

        <!-- GURU 2 -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-guru shadow-sm h-100">
                <img src="<?php echo e(asset('assets/avataaars (2).png')); ?>"
                     class="foto-guru" alt="Foto Guru 2">

                <div class="card-body text-center">
                    <h5 class="fw-bold text-primary">Ibu Imas</h5>
                    <p>Gim</p>
                </div>
            </div>
        </div>

        <!-- GURU 3 -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-guru shadow-sm h-100">
                <img src="<?php echo e(asset('assets/avataaars (3).png')); ?>"
                     class="foto-guru" alt="Foto Guru 3">

                <div class="card-body text-center">
                    <h5 class="fw-bold text-primary">Pak Adi</h5>
                    <p>Pengembangan Web</p>
                </div>
            </div>
        </div>

        <!-- GURU 4 -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-guru shadow-sm h-100">
                <img src="<?php echo e(asset('assets/avataaars (4).png')); ?>"
                     class="foto-guru" alt="Foto Guru ">

                <div class="card-body text-center">
                    <h5 class="fw-bold text-primary">Pak Andi</h5>
                    <p>Desain UI/UX</p>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- TABEL DATA GURU -->
<div class="mt-5 mb-5">

    <h3 class="fw-bold mb-3" style="color: #123b70;">
        Tabel Data Guru
    </h3>

    <div class="card shadow-sm p-4">
        <div class="table-responsive">

            <table class="table table-bordered table-striped text-center align-middle">

                <thead style="background-color: #123b70; color: white;">
                    <tr>
                        <th>No</th>
                        <th>Nama Guru</th>
                        <th>NIP</th>
                        <th>Mata Pelajaran</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Pak Andi</td>
                        <td>-</td>
                        <td>Desain UI/UX</td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Ibu Imas</td>
                        <td>-</td>
                        <td>Gim</td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Pak Adi</td>
                        <td>-</td>
                        <td>Pengembangan Web</td>
                    </tr>

                    <tr>
                        <td>4</td>
                        <td>Ibu Suminar</td>
                        <td>-</td>
                        <td>Tenaga Pendidik</td>
                    </tr>
                </tbody>

            </table>

        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="text-center mt-5 py-4 text-secondary">
    &copy; 2026 Profil Jurusan PPLG
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html><?php /**PATH C:\Users\user\web_jurusan\resources\views/portofolio/guru.blade.php ENDPATH**/ ?>