<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Website PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #dcecff, #ffffff);
            color: #092e78;
        }

        /* NAVBAR */

        .navbar {
            width: 100%;
            padding: 20px 7%;
            background: linear-gradient(90deg, #0750b9, #0874ed);
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .navbar h2 {
            font-size: 25px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
        }

        /* CONTAINER */

        .container {
            max-width: 1200px;
            min-height: 85vh;
            margin: auto;
            padding: 50px 30px;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
        }

        /* BAGIAN WELCOME */

        .welcome {
            flex: 1;
            text-align: center;
        }

        .welcome h1 {
            font-size: 43px;
            color: #073b91;
            margin-bottom: 20px;
        }

        .welcome p {
            font-size: 18px;
            line-height: 1.6;
        }

        .illustration {
            margin-top: 35px;
            font-size: 110px;
        }

        .welcome .tagline {
            margin-top: 20px;
            color: #0874ed;
            font-weight: bold;
        }

        /* BAGIAN LOGIN */

        .login-box {
            width: 430px;
            padding: 40px 35px;
            background: white;
            border-radius: 25px;
            box-shadow: 0 8px 30px rgba(0, 80, 180, 0.15);
            text-align: center;
            border: 1px solid #cce0ff;
        }

        .logo {
            width: 75px;
            height: 75px;
            background: #0874ed;
            color: white;
            border-radius: 50%;
            margin: auto;

            display: flex;
            justify-content: center;
            align-items: center;

            font-size: 28px;
            font-weight: bold;
        }

        .login-box h2 {
            font-size: 30px;
            margin-top: 15px;
            margin-bottom: 10px;
        }

        .login-box p {
            margin-bottom: 25px;
            color: #526b94;
        }

        /* INPUT */

        .input-box {
            width: 100%;
            padding: 15px;
            margin-bottom: 17px;
            border: 1px solid #c4dcff;
            border-radius: 15px;
            outline: none;
            font-size: 15px;
        }

        .input-box:focus {
            border-color: #0874ed;
            box-shadow: 0 0 5px #9ac7ff;
        }

        /* OPTIONS */

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .options a {
            text-decoration: none;
            color: #0874ed;
        }

        /* BUTTON LOGIN */

        .login-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(90deg, #0874ed, #0750b9);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-btn:hover {
            background: #06439c;
        }

        /* GOOGLE */

        .divider {
            margin: 20px 0;
            color: #777;
        }

        .google-btn {
            width: 100%;
            padding: 14px;
            background: white;
            border: 1px solid #0874ed;
            border-radius: 15px;
            color: #073b91;
            font-size: 15px;
            cursor: pointer;
        }

        /* REGISTER */

        .register {
            margin-top: 22px;
            font-size: 14px;
        }

        .register a {
            color: #0874ed;
            text-decoration: none;
            font-weight: bold;
        }

        /* RESPONSIVE MOBILE */

        @media screen and (max-width: 768px) {

            .navbar {
                padding: 18px 20px;
            }

            .navbar h2 {
                font-size: 21px;
            }

            .navbar a {
                font-size: 13px;
                margin-left: 10px;
            }

            .container {
                flex-direction: column;
                padding: 30px 18px;
                gap: 25px;
            }

            .welcome {
                width: 100%;
            }

            .welcome h1 {
                font-size: 29px;
            }

            .welcome p {
                font-size: 15px;
            }

            .illustration {
                font-size: 65px;
                margin-top: 15px;
            }

            .login-box {
                width: 100%;
                max-width: 430px;
                padding: 30px 22px;
            }

            .login-box h2 {
                font-size: 26px;
            }

        }

        /* RESPONSIVE HP KECIL */

        @media screen and (max-width: 380px) {

            .navbar a {
                margin-left: 5px;
                font-size: 11px;
            }

            .welcome h1 {
                font-size: 25px;
            }

            .login-box {
                padding: 25px 15px;
            }

            .options {
                font-size: 11px;
            }

        }

    </style>
</head>

<body>

    <!-- NAVBAR -->

    <div class="navbar">

        <h2>&lt;/&gt; PPLG</h2>

        <div>
            <a href="/">Beranda</a>
            <a href="#">Tentang</a>
        </div>

    </div>


    <!-- CONTAINER -->

    <div class="container">

        <!-- WELCOME -->

        <div class="welcome">

            <h1>
                Selamat Datang
                <br>
                di Website PPLG!
            </h1>

            <p>
                Masuk untuk mengakses informasi
                lengkap tentang Jurusan PPLG.
            </p>

            <div class="illustration">
                💻 🎓 👩🏻‍💻
            </div>

            <p class="tagline">
                Pengembangan Perangkat Lunak dan Gim
            </p>

        </div>


        <!-- LOGIN FORM -->

        <div class="login-box">

            <div class="logo">
                &lt;/&gt;
            </div>

            <h2>Login Akun</h2>

            <p>
                Masukkan akun Anda untuk melanjutkan
            </p>


            <form action="<?php echo e(route('proses_login')); ?>" method="POST">

                <?php echo csrf_field(); ?>

                <input
                    type="email"
                    name="email"
                    class="input-box"
                    placeholder="Email Anda"
                    required
                >

                <input
                    type="password"
                    name="password"
                    class="input-box"
                    placeholder="Password"
                    required
                >

                <div class="options">

                    <label>
                        <input type="checkbox" name="remember">
                        Ingat saya
                    </label>

                    <a href="#">
                        Lupa Password?
                    </a>

                </div>

                <button type="submit" class="login-btn">
                    Login
                </button>

            </form>


            <div class="divider">
                ───── atau ─────
            </div>

            <button type="button" class="google-btn">
                🌐 Login dengan Google
            </button>


            <div class="register">

                Belum punya akun?

                <a href="#">
                    Daftar di sini
                </a>

            </div>

        </div>

    </div>

</body>
</html><?php /**PATH C:\Users\user\web_jurusan\resources\views/auth/login.blade.php ENDPATH**/ ?>