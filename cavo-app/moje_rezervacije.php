<?php
session_start();

// konekcija
$host = "localhost";
$user = "root";
$password = "";
$db = "cavo_reserve";
$konekcija = mysqli_connect($host, $user, $password, $db);

// ako korisnik nije prijavljen
if(!isset($_SESSION['sifra_klijenta'])){
    header("Location: prijava.php");
    exit();
}

$sifra_klijenta = $_SESSION['sifra_klijenta'];

// upit za rezervacije tog klijenta
$upit = "
SELECT r.sifra_rezervacije,
       r.datum_prijavljivanja,
       r.datum_odlaska,
       r.broj_gostiju,
       r.status_rezervacije,
       sj.naziv_jedinice,
       s.adresa_smestaja,
       s.tip_smestaja
FROM rezervacija r
JOIN smestajna_jedinca sj
ON r.sifra_smestajne_jedinice = sj.sifra_smestajne_jedinice
JOIN smestaj s
ON sj.sifra_smestaja = s.sifra_smestaja
WHERE r.sifra_klijenta = '$sifra_klijenta'
ORDER BY r.datum_rezervacije DESC
";

$rez = mysqli_query($konekcija, $upit);

// odjava
if(isset($_POST['logout'])){
    session_destroy(); //sesija se prekida i brišu svi upamćeni podaci u sesiji, odnosno odjavljujemo se sa sajta
    header("Location: prijava.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
<meta charset="UTF-8">
<title>Moje rezervacije</title>
<link rel="stylesheet" href="css/moje_rezervacije.css">
<style>
body{
    margin:0;
    background:
        linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.45)),
        url("slike/4.jpg") center/cover no-repeat;
    font-family: Arial;
    color:white;
}


</style>
</head>

<body>

<header>
    <img src="slike/cavologo-removebg-preview.png" alt="Logo">
    <nav>
        <ul>
            <li><a href="pocetna.html">Početna</a></li>
            <li><a href="otkazivanje.php">Otkazivanje</a></li>
            <li><a href="refundacija.php">Refundacija</a></li>
            <li><a href="moja_rezervacija.php">Moje rezervacije</a></li>
        </ul>
    </nav>
</header>

<div class="container">

<h2>Moje rezervacije</h2>

<table>
    <tr>
        <th>Šifra</th>
        <th>Smeštaj</th>
        <th>Adresa</th>
        <th>Tip</th>
        <th>Dolazak</th>
        <th>Odlazak</th>
        <th>Gosti</th>
        <th>Status</th>
    </tr>

<?php
if(mysqli_num_rows($rez) > 0){
    while($r = mysqli_fetch_assoc($rez)){
        echo "
        <tr>
            <td>{$r['sifra_rezervacije']}</td>
            <td>{$r['naziv_jedinice']}</td>
            <td>{$r['adresa_smestaja']}</td>
            <td>{$r['tip_smestaja']}</td>
            <td>{$r['datum_prijavljivanja']}</td>
            <td>{$r['datum_odlaska']}</td>
            <td>{$r['broj_gostiju']}</td>
            <td>{$r['status_rezervacije']}</td>
        </tr>
        ";
    }
}
else{
    echo "<tr><td colspan='8'>Nemate nijednu rezervaciju.</td></tr>";
}
?>

</table>

<form method="post">
    <button type="submit" name="logout" class="logout">Odjavi se</button>
</form>

</div>

</body>
</html>
