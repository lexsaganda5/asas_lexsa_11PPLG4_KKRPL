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
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #dceeff, #ffffff);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            min-height: 600px;
            display: flex;
            align-items: center;
            justify-content: space-around;
            background: white;
            border-radius: 25px;
            box-shadow: 0 5px 25px rgba(0, 80, 180, 0.2);
            padding: 40px;
        }

        .welcome {
            width: 50%;
            text-align: center;
            padding: 20px;
        }

        .welcome h1 {
            color: #073b91;
            font-size: 38px;
            margin-bottom: 20px;
        }

        .welcome p {
            color: #24477f;
            font-size: 17px;
            line-height: 1.6;
        }

        .illustration {
            font-size: 100px;
            margin-top: 40px;
        }

        .login-box {
            width: 400px;
            background: #ffffff;
            padding: 35px;
            border-radius: 25px;
            box-shadow: 0 5px 20px rgba(0, 80, 180, 0.15);
            text-align: center;
            border: 1px solid #d5e6ff;
        }

        .logo {
            width: 70px;
            height: 70px;
            background: #0874ed;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: auto;
            font-size: 25px;
            font-weight: bold;
        }

        .login-box h2 {
            color: #073b91;
            margin-top: 15px;
            margin-bottom: 10px;
        }

        .login-box p {
            color: #35517e;
            margin-bottom: 25px;
        }

        .input-box {
            width: 100%;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid #b8d5ff;
            border-radius: 15px;
            outline: none;
            font-size: 15px;
        }

        .options {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .options a {
            color: #0874ed;
            text-decoration: none;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background: #0874ed;
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-btn:hover {
            background: #064eb5;
        }

        .google-btn {
            width: 100%;
            padding: 13px;
            background: white;
            border: 1px solid #0874ed;
            border-radius: 15px;
            color: #073b91;
            cursor: pointer;
        }

        .register {
            margin-top: 20px;
            font-size: 14px;
        }

        .register a {
            color: #0874ed;
            text-decoration: none;
            font-weight: bold;
        }

        /* Tampilan Mobile */

        @media screen and (max-width: 768px) {

            body {
                padding: 15px;
            }

            .container {
                flex-direction: column;
                padding: 20px;
            }

            .welcome {
                width: 100%;
                padding: 10px;
            }

            .welcome h1 {
                font-size: 27px;
            }

            .welcome p {
                font-size: 14px;
            }

            .illustration {
                font-size: 65px;
                margin-top: 15px;
                margin-bottom: 20px;
            }

            .login-box {
                width: 100%;
                max-width: 400px;
                padding: 25px 20px;
            }
        }

    </style>
</head>

<body>

    <div class="container">

        <!-- Bagian Selamat Datang -->
        <div class="welcome">

            <h1>
                Selamat Datang
                <br>
                di Website PPLG!
            </h1>

            <p>
                Masuk untuk mengakses informasi lengkap
                tentang Jurusan PPLG.
            </p>

            <div class="illustration">
                💻 🎓
            </div>

        </div>

        <!-- Bagian Login -->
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
                    placeholder="Email"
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
                        <input type="checkbox">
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

            <br>

            <button class="google-btn">
                Login dengan Google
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