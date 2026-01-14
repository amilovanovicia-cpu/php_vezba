<?php 
    require_once "models/baza.php";
    // Selektovanje iz baze - Vraca nam mysqli_result objekat koji ima "num_rows" parametar
    $rezultat = $baza->query("SELECT * FROM proizvodi");

    // Vraca nam sve proizvode iz baze podataka, kao asocijativni niz
    $proizvodi = $rezultat->fetch_all(MYSQLI_ASSOC);
    // echo '<pre>';
    // var_dump($proizvodi);
    // echo '</pre>';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pocetna</title>
</head>
<body>
    <?php foreach($proizvodi as $proizvod): ?>
        <div>
            <h1><?= $proizvod["ime"] ?></h1>
            <p><?= $proizvod["ime"] ?></p>
            <p>Cena proizvoda: <?= $proizvod["cena"] ?></p>
            <p>Kolicina: <?= $proizvod["kolicina"] == 0 ? "Nema na stanju" : $proizvod["kolicina"] ?></p>
            <a href="proizvod.php?id=<?= $proizvod["id"] ?>">Pogledaj proizvod</a>
        </div>
    <?php endforeach; ?>
</body>
</html>