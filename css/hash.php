 <?php  $password = "admin"; 
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        echo "El hash para '{$password}' es: " . $hashed_password;
    ?>