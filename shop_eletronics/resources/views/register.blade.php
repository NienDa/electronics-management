<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 40px 36px;
            width: 100%;
            max-width: 500px;
        }

        h1 {
            font-size: 1.4rem;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 28px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 16px;
        }

        label {
            font-size: 0.82rem;
            font-weight: 500;
            color: #555;
        }

        input {
            padding: 10px 12px;
            border: 1px solid #d4d4d4;
            border-radius: 6px;
            font-size: 0.92rem;
            color: #1a1a1a;
            outline: none;
            transition: border-color 0.15s;
        }

        input:focus { border-color: #555; }

        button {
            width: 100%;
            margin-top: 8px;
            padding: 11px;
            background: #1a1a1a;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 0.92rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.15s;
        }

        button:hover { background: #333; }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 0.82rem;
            color: #888;
        }

        .footer a { color: #1a1a1a; text-decoration: none; font-weight: 500; }
        .footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Đăng ký</h1>
        <form action="/register_submit" method="POST">
            @csrf
            <div class="field">
                <label for="name">Họ và tên</label>
                <input type="text" id="name" name="name" placeholder="user name" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="abc@mail.com" required>
            </div>
            <div class="field">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit">Tạo tài khoản</button>
        </form>
        <p class="footer">Đã có tài khoản? <a href="/login">Đăng nhập</a></p>
    </div>
</body>
</html>