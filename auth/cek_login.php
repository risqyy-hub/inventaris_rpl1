<?php

session_start();

include "../config/koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query(
$conn,
"SELECT * FROM user
WHERE username='$username'
AND password='$password'"
);

$data = mysqli_fetch_assoc($query);

if($data){

    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = $data['role'];

    if($data['role']=="admin"){

        header(
        "Location:../admin/index.php"
        );

    }else{

        header(
        "Location:../user/index.php"
        );

    }

}else{

    echo "
    <script>
    alert('Login Gagal');
    window.location='login.php';
    </script>
    ";

}

?>