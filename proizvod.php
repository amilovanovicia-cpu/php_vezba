<?php 

    // Proveravamo da li postoji id u query stringu i da li je prazan
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        die("Niste uneli ispravan ID");
    }

    // Vrsimo poziv ka bazi podataka
    require_once "models/baza.php";

    $id_proizvoda = $_GET['id'];
    
    // Vrsimo uppit u bazu
    $rezultat = $baza->query("SELECT * FROM proizvodi WHERE id = $id_proizvoda");

    // Ukoliko nema trazenog proizvoda, izbacujemo gresku
    if ($rezultat->num_rows == 0) {
        die("Ovaj proizvod ne postoji");
    };

    // Uzimanje samo jednog proizvoda
    $proizvod = $rezultat->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proizvod</title>
</head>
<body>
    <div>
        <h1><?= $proizvod["ime"] ?></h1>
        <p><?= $proizvod["ime"] ?></p>
        <p>Cena proizvoda: <?= $proizvod["cena"] ?></p>
        <p>Kolicina: <?= $proizvod["kolicina"] == 0 ? "Nema na stanju" : $proizvod["kolicina"] ?></p>
    </div>
</body>
</html>