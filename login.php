<!DOCTYPE html>
<html>
    <head>
        <title>Login Aplikasi</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="style.css">
    </head>
    <header>
        Selamat Datang
    </header>
    
    <body class="login-body"> 
        <div class="login-box">
            <h2>Login Aplikasi</h2>
            <form method="post" action="ceklogin.php">
                
                <label for="username">Username</label>
                <input type="text" placeholder="Masukkan username Anda" name="username" id="username" required>
                
                <label for="password">Password</label>
                <input type="password" placeholder="Masukkan password Anda" name="password" id="password" required>
                
                <input type="submit" value="Login">
            </form>
        </div>
        
        <footer>
            Copyright &copy; 2024
        </footer>
    </body>
</html>