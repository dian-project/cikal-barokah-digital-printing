
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login User - Cikal Barokah</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;

            background:
                linear-gradient(rgba(0, 0, 0, 0.60),
                                rgba(0, 0, 0, 0.60)),
                url("{{ asset('assets/images/background.png') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .login-box {
            width: 380px;
            max-width: 92%;
            background: white;
            padding: 35px;
            border-radius: 12px;
            position: relative;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.3);
        }

        .close-btn {
            position: absolute;
            top: 15px;
            right: 18px;
            font-size: 25px;
            color: #777;
            text-decoration: none;
            font-weight: bold;
            line-height: 1;
            transition: 0.2s;
        }

        .close-btn:hover {
            color: #f5c400;
            transform: scale(1.15);
        }

        .logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo img {
            width: 100px;
            height: 100px;
            object-fit: contain;
        }

        h2 {
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
            font-size: 13px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #f5c400;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #dfb000;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .success {
            color: #15803d;
            font-size: 13px;
            margin-bottom: 12px;
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 30px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-box">

    <a href="{{ route('home') }}"
       class="close-btn"
       title="Kembali ke Beranda">&times;</a>

    <div class="logo">
        <img src="{{ asset('assets/images/logo.png') }}"
             alt="Logo Cikal Barokah">
    </div>

    <h2>User Login</h2>
    <p class="subtitle">Cikal Barokah Digital Printing</p>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('user.login.process') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="email"
               name="email"
               value="{{ old('email') }}"
               placeholder="Masukkan email"
               required>

        <label>Password</label>
        <input type="password"
               name="password"
               placeholder="Masukkan password"
               required>

        <button type="submit">LOGIN</button>
    </form>

</div>

</body>
</html>
