<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Student</title>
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
         select {
            width: 100%;
            padding: 12px;
            border-radius: 25px;
            border: 1px solid white;
            background: rgba(255, 255, 255, 0.15);
            color: white;
            font-size: 14px;
            backdrop-filter: blur(5px);
            outline: none;
        }
        select option {
            background: #5d2ea3;
            color: white;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Register</h2>

        <div class="input-box">
            <input type="text" placeholder="Username">
            <span class="icon">👤</span>
        </div>

        <div class="input-box">
            <input type="email" placeholder="Email">
            <span class="icon">📧</span>
        </div>

        <div class="input-box">
            <select>
                <option value="" disabled selected>Select Grade Level</option>
                <option value="primary">SD / Primary</option>
                <option value="junior">SMP / Junior High</option>
                <option value="senior">SMA / Senior High</option>
                <option value="college">Universitas / College</option>
            </select>
        </div>

        <div class="input-box">
            <input type="password" placeholder="Password">
            <span class="icon">🔒</span>
        </div>

        <div class="input-box">
            <input type="password" placeholder="Confirm Password">
            <span class="icon">🔒</span>
        </div>

        <button class="login-btn">Sign Up</button>

        <div class="register-link">
            Already have an account? <a href="{{ url('login') }}">Login</a>
        </div>
    </div>
</body>
</html>
