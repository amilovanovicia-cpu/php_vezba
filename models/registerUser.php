<?php 
    if (!isset($_POST['email']) || empty($_POST['email'])) {
        echo 'Niste uneli email';
    }

    if (!isset($_POST['password']) || empty($_POST['password'])) {
        echo 'Niste uneli password';
    }

    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    // var_dump($hashed_password);

    require_once "baza.php";

    $rezultat = $baza->query("INSERT INTO korisnici (email, sifra) VALUES ('$email', '$hashed_password')");

    if ($rezultat) {
        echo 'Korisnik uspesno registrovan';
    }

?>