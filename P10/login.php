<?php
$username = $_POST['username'];
$password = $_POST['password'];

if (
    // Pengecekan Kredensial Pertama (Joko)
    (($username == "joko") && ($password == "passjoko")) 
    || 
    // Pengecekan Kredensial Kedua (Amir)
    (($username == "amir") && ($password == "passamir"))
) {
    echo "Login sukses!";
} else {
    echo "Login gagal!";
}
?>