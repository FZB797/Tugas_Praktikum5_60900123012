<?php 
    session_start(); 
 
    $input_username = $_POST['username']; 
    $input_password = $_POST['password']; 

    $users = [
        'Admin' => 'pass@admiN1',
        'Anita' => 'pass@anitA2',
        'Sapta' => 'pass@saptA3',
        'Fauzan' => '23012'
    ];
    
    $login_success = false;
    $user_found = false;
    
    if(empty($input_username) || empty($input_password)){ 
        echo "<script>alert('Username dan Password belum diisi')</script>"; 
        echo "<meta http-equiv='refresh' content='1;url=login.php'>"; 
        exit();
    }

    foreach ($users as $username => $stored_password) {
        if ($input_username === $username) {
            $user_found = true;
            if ($input_password === $stored_password) {
                $login_success = true;
                $_SESSION['username'] = $username;
                $_SESSION['login'] = 1;
                break;
            }
        }
    }

    if($login_success){ 
        header('location:index.php');
    } else {
        if ($user_found) {
            echo "<script>alert('Password yang dimasukkan salah')</script>"; 
        } else {
            echo "<script>alert('Username tidak terdaftar')</script>"; 
        }
        echo "<meta http-equiv='refresh' content='1;url=login.php'>"; 
    }
?>