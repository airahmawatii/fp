<!DOCTYPE html>
<html>
<head>
    <title>Login Akademik</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
        }
        .box {
            width: 350px;
            margin: 100px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 15px #ddd;
        }
        input, select {
            width: 100%; padding: 10px; margin: 8px 0;
            border-radius: 8px; border: 1px solid #ccc;
        }
        button {
            width: 100%; padding: 10px;
            background: #3a7afe; color: white;
            border: none; border-radius: 8px;
        }
        h2 { text-align: center; }
    </style>
</head>
<body>

<div class="box">
    <h2>Login Sistem Deadline</h2>
    <form action="process_login.php" method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button>Login</button>
    </form>
</div>

</body>
</html>
