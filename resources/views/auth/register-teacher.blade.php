<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Teacher</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background: linear-gradient(#5d2ea3, #9b5de5);
            background-image: url('{{ asset('assets/img/bg-login.png') }}');
            background-size: cover;
            background-position: center;
        }

        .login-box {
    background: rgba(255, 255, 255, 0.15); /* transparan putih tipis */
    border-radius: 15px;
    padding: 30px;
    width: 320px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(15px); /* efek blur lebih kuat */
    -webkit-backdrop-filter: blur(15px); /* dukungan Safari */
    text-align: center;
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.4); /* garis pinggir putih transparan */
}


        .login-box h2 {
            margin-bottom: 20px;
        }

        .input-box {
            position: relative;
            margin-bottom: 20px;
        }

        .input-box input {
            width: 100%;
            padding: 12px 1px 12px 15px;
            border: none;
            border-radius: 25px;
            outline: none;
            font-size: 14px;
        }

        .input-box .icon {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            font-size: 16px;
            color: gray;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .remember-forgot a {
            color: #fff;
            text-decoration: none;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 25px;
            background: white;
            color: #5d2ea3;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #eee;
        }

        .register-link {
            margin-top: 15px;
            font-size: 12px;
        }

        .register-link a {
            color: #fff;
            text-decoration: none;
        }
          .mode-options {
            text-align: left;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .mode-options label {
            display: block;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Register as Teacher</h2>

        <div class="input-box">
            <input type="text" placeholder="Full Name">
            <span class="icon">👤</span>
        </div>

        <div class="input-box">
            <input type="email" placeholder="Email">
            <span class="icon">📧</span>
        </div>

        <div class="input-box">
            <input type="text" placeholder="Subject Expertise">
            <span class="icon">📚</span>
        </div>

        <div class="input-box">
            <input type="password" placeholder="Password">
            <span class="icon">🔒</span>
        </div>

        <!-- Mode Mengajar -->
        <div class="mode-options">
            <label><input type="checkbox" name="mode[]" value="offline"> 📍 Offline</label>
            <label><input type="checkbox" name="mode[]" value="online"> 🌐 Online</label>
        </div>

        <button class="login-btn">Sign Up</button>

        <div class="register-link">
            <a href="{{ url('register-choice') }}">Back</a>
        </div>
    </div>
</body>
</html>
