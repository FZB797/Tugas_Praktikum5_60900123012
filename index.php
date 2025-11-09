<?php 
    session_start(); 
    ob_start(); 
 
   // Mengecek session (Requirement 6)
    if(empty($_SESSION['username'])){ 
        echo "<script>alert('Anda harus login terlebih dahulu')</script>"; 
        echo "<meta http-equiv='refresh' content='0; url=login.php'>"; 
        exit(); // Hentikan eksekusi jika belum login
    } 
    
    $username = $_SESSION['username'];
         
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Dashboard</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                Dashboard
                <span style="font-size: 16px;">Hi, <?php echo htmlspecialchars($username); ?></span>
            </div>
        </header>
        
        <div class="container">
            <aside>
                <ul class="menu">
                    <li>
                        <a href="index.php">Dashboard</a>
                    </li>
                    <li>
                        <a href="makanankhas.php">Makanan Khas</a>
                    </li>
                    <li>
                        <a href="logout.php">Keluar</a>
                    </li>
                </ul>
            </aside>
            
            <section class="main">
                <h1>Dashboard Utama</h1>
                <div class="card">
                    <p>Anda telah berhasil login.</p>
                    <p>Anda login sebagai: <b><?php echo htmlspecialchars($username); ?></b></p>
                </div>
            </section>
        </div>
        
        <footer>
            Copyright &copy; 2024
        </footer>
    </body>
</html>
<?php 
    ob_end_flush();
?>