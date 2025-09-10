<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registers</title>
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
        .role-btn {
            display: block;
            width: 100%;
            padding: 15px;
            margin-top: 15px;
            border-radius: 25px;
            border: 1px solid white;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 16px;
            cursor: pointer;
            backdrop-filter: blur(5px);
            transition: 0.3s;
        }
        .role-btn:hover {
            background: rgba(255, 255, 255, 0.4);
            color: #5d2ea3;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Register As</h2>

        <button class="role-btn" onclick="window.location.href='{{ url('register-teacher') }}'">👨‍🏫 Teacher</button>
        <button class="role-btn" onclick="window.location.href='{{ url('register-student') }}'">👩‍🎓 Student</button>

        <div class="register-link">
            Already have an account? <a href="{{ url('login') }}">Login</a>
        </div>
    </div>
</body>