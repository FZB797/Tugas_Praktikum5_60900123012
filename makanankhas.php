<?php 
    session_start(); 
    ob_start(); 

    if(empty($_SESSION['username'])){ 
        echo "<script>alert('Anda harus login terlebih dahulu')</script>"; 
        echo "<meta http-equiv='refresh' content='0; url=login.php'>"; 
        exit();
    } 
    
    $username = $_SESSION['username'];
         
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Daftar Makanan Khas Sulawesi Selatan</title>
        <link rel="stylesheet" href="style.css">
        <script src="js/jquery-3.7.1.min.js"></script>
    </head>
    <body>
        <header>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                Makanan Khas
                <span style="font-size: 16px;">Hi, <?php echo htmlspecialchars($username); ?></span>
            </div>
        </header>
        
        <div class="container">
            <aside class="sidebar">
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
                <h1>Daftar Makanan Khas Sulawesi Selatan</h1>
                <form id="food-form">
                    <h2>Tambah Makanan Khas</h2>
                    <label for="food-name">Nama Makanan:</label><input
                        type="text"
                        id="food-name"
                        name="food-name"
                        placeholder="Masukkan nama makanan...">
                    <label for="food-desc">Deskripsi Makanan:</label><input
                        type="text"
                        id="food-desc"
                        name="food-desc"
                        placeholder="Masukkan deskripsi makanan...">
                    <label for="food-image">Gambar Makanan:</label><input type="file" id="food-image" name="food-image">
                    <div class="add-button">
                        <button type="submit" id="submit-btn">Tambah</button>
                    </div>
                </form>
                <table id="food-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Makanan</th>
                            <th>Gambar</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Coto Makassar</td>
                            <td><img src="assets/coto-makassar.jpg" alt="Coto Makassar" width="100"></td>
                            <td>Hidangan sup tradisional khas Makassar, terbuat dari daging sapi danrempah khas.</td>
                            <td>
                                <button class="edit-btn" onclick="editRow(this)">Edit</button>
                                <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Pallubasa</td>
                            <td><img src="assets/pallubasa.jpg" alt="Pallubasa" width="100"></td>
                            <td>Makanan khas Makassar, mirip dengan Coto Makassar namun dengantambahan
                                kelapa parut.</td>
                            <td>
                                <button class="edit-btn">Edit</button>
                                <button class="delete-btn">Hapus</button>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Pisang Ijo</td>
                            <td><img src="assets/pisang-ijo.jpg" alt="Pisang Ijo" width="100"></td>
                            <td>Hidangan penutup berbahan dasar pisang yang dibalut dengan adonantepung
                                berwarna hijau.</td>
                            <td>
                                <button class="edit-btn" onclick="editRow(this)">Edit</button>
                                <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </section>
        </div>

        <script>
        let editingRow = null;
        
        $(document).ready(function () {

            const $foodForm = $("#food-form");
            const $foodTable = $("#food-table tbody");
            $foodForm.on('submit', function (e) {
                e.preventDefault();

                const foodName = $("#food-name").val();
                const foodDesc = $("#food-desc").val();
                const foodImage = $("#food-image")[0].files[0];
                
                if (editingRow) {
                    setTimeout('editingRow = null;', 100);
                } else {
                    if (foodName && foodDesc) {

                        const newRow = $('<tr></tr>');
                        const cellNo = $('<td></td>').text($foodTable.children().length + 1);
                        const cellName = $('<td></td>').text(foodName);
                        const cellImage = $('<td></td>');
                        const cellDesc = $('<td></td>').text(foodDesc);
                        const cellAction = $('<td></td>');

                        const reader = new FileReader();
                        reader.onload = function (e) {
                            cellImage.html(`<img src="${e.target.result}" alt="${foodName}"width="100">`); 
                        };
                        reader.readAsDataURL(foodImage);
                        cellAction.html(`
                            <button class="edit-btn">Edit</button>
                            <button class="delete-btn">Hapus</button>
                        `);
                        newRow.append(cellNo, cellName, cellImage, cellDesc, cellAction);
                        $foodTable.append(newRow);
                        
                        $foodForm[0].reset();
                    } else {
                        alert("Nama dan Deskripsi harus diisi.");
                    }
                }
            });

            $foodTable.on('click', '.delete-btn', function () {
                $(this).closest('tr').remove();
                $foodTable.find('tr').each(function (index) {
                    $(this).find('td:first').text(index + 1);
                });
            });
        });
        </script>
        
        <footer>
            Copyright &copy; 2024
        </footer>
    </body>
</html>
<?php 
    ob_end_flush();
?>