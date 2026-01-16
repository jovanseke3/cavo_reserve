<?php
session_start();

// konekcija
$host="localhost";
$user="root";
$password="";
$db="cavo_reserve";
$konekcija=mysqli_connect($host,$user,$password,$db);

// provera prijave
if(!isset($_SESSION['sifra_klijenta'])){
    header("Location: prijava.php");
    exit();
}

$sifra_klijenta = $_SESSION['sifra_klijenta'];

// proverava da li je kliknuto dugme otkazi i čekirane rezervacije za otkazivanje
if(isset($_POST['otkazi']) && isset($_POST['rezervacije'])){
    //$_POST['rezervacije' je niz i sa petljom prolazimo kroz svaki clan tog niza
    foreach($_POST['rezervacije'] as $sifra_rez){
        //uzimamo podatke o sifri rezervacije i čistimo od neželjenih karaktera
        $sifra_rez = mysqli_real_escape_string($konekcija,$sifra_rez);

        // uzimamo datum dolaska
        $upitdolazak = "SELECT datum_prijavljivanja
             FROM rezervacija
             WHERE sifra_rezervacije='$sifra_rez'";
        $q = mysqli_query($konekcija, $upitdolazak);

        $red = mysqli_fetch_assoc($q);

        $datum_dolaska = $red['datum_prijavljivanja'];
        $danas = date("Y-m-d");

        // razlika u danima
        $razlika = (strtotime($datum_dolaska) - strtotime($danas)) / (60*60*24);

        // provera
        if($razlika < 2){
            echo "<script>
                alert('Nemate pravo da otkažete ovu rezervaciju na osnovu pravila otkazivanja.');
                window.location.href='pocetna.php';
            </script>";
            exit();
        }

        // ako je dozvoljeno
        $dozvoljeno="UPDATE rezervacija
             SET status_rezervacije='Otkazano'
             WHERE sifra_rezervacije='$sifra_rez'";
        $rezdoz=mysqli_query($konekcija,$dozvoljeno);
    }

    echo "<script>
        alert('Rezervacija je uspešno otkazana.');
        window.location.href='moje_rezervacije.php';
    </script>";
}

//prikazujemo rezervaciju 
$upit = "
SELECT r.sifra_rezervacije, s.adresa_smestaja, sj.naziv_jedinice,
       r.datum_prijavljivanja, r.datum_odlaska
FROM rezervacija r
JOIN smestajna_jedinca sj 
    ON r.sifra_smestajne_jedinice = sj.sifra_smestajne_jedinice
JOIN smestaj s 
    ON sj.sifra_smestaja = s.sifra_smestaja
WHERE r.sifra_klijenta='$sifra_klijenta'
AND r.status_rezervacije='Rezervisano'
";

$rez = mysqli_query($konekcija,$upit);
?>

<!DOCTYPE html>
<html lang="sr">
<head>
<meta charset="UTF-8">
<title>Otkazivanje rezervacije</title>
<link rel="stylesheet" href="css/otkazivanje.css">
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

<div class="container">

<div class="pravila">
    <h2>Pravila otkazivanja</h2>
    <ul>
        <li>Otkazivanje je moguće najkasnije 48h pre dolaska.</li>
        <li>Novac se vraća samo za kartična plaćanja.</li>
        <li>CavoCard uplate se ne refundiraju.</li>
    </ul>
</div>

<h2>Vaše rezervacije</h2>

<form method="post">

<table>
<tr>
    <th>Izbor</th>
    <th>Smeštaj</th>
    <th>Jedinica</th>
    <th>Dolazak</th>
    <th>Odlazak</th>
</tr>

<?php
if(mysqli_num_rows($rez) > 0){

    while($row = mysqli_fetch_assoc($rez)){
        echo "
        <tr>
            <td><input type='checkbox' name='rezervacije[]' value='{$row['sifra_rezervacije']}'></td>
            <td>{$row['adresa_smestaja']}</td>
            <td>{$row['naziv_jedinice']}</td>
            <td>{$row['datum_prijavljivanja']}</td>
            <td>{$row['datum_odlaska']}</td>
        </tr>
        ";
    }

} else {
    echo "<tr><td colspan='5'>Nemate aktivnih rezervacija.</td></tr>";
}
?>

</table>

<br>

<button type="submit" name="otkazi" class="otkazi">Otkaži rezervaciju</button>
<a href="pocetna.html" class="nazad">Nazad na početnu</a>

</form>

</div>

</body>
</html>