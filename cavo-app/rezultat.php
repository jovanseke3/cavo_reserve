<?php

session_start();
//konekcija 
$host="localhost";
$user="root";
$password="";
$db="cavo_reserve";
$konekcija=mysqli_connect($host,$user,$password,$db);
//preuzimamo podatke
if(!isset($_POST['adresa']) || !isset($_POST['kapacitet'])){
    header("Location: pocetna.html");
    exit();
}
//uzimamo podatke iz forme
$adresa = mysqli_real_escape_string($konekcija, $_POST['adresa']);
$tip = mysqli_real_escape_string($konekcija, $_POST['tip']);
$kapacitet = $_POST['kapacitet'];
$dolazak = $_POST['dolazak'];
$odlazak = $_POST['odlazak'];

$_SESSION['dolazak'] = $dolazak; //pamtimo podatke 
$_SESSION['odlazak'] = $odlazak;
$_SESSION['broj_gostiju'] = $kapacitet;

//stavljamo uslov da datum dolaska mora biti pre datuma odlaska
if($dolazak >= $odlazak){ //formati se leksikografski uporedjuju
    echo "<script>
        alert('Datum odlaska mora biti posle datuma dolaska!');
        window.location.href='pocetna.html';
    </script>";
    exit();
}
//preko upita tražimo sve informacije iz baze koje su nam potrebne
$upit = "
SELECT 
    sj.sifra_smestajne_jedinice,
    s.adresa_smestaja,
    s.tip_smestaja,
    sj.naziv_jedinice,
    sj.kapacitet,
    sj.slika,
    DATEDIFF('$odlazak', '$dolazak') AS broj_noci,
    sj.cena * DATEDIFF('$odlazak', '$dolazak') AS ukupna_cena
FROM smestaj s
JOIN smestajna_jedinca sj
ON s.sifra_smestaja = sj.sifra_smestaja
WHERE sj.status_jedinice = 'Slobodno'
AND sj.kapacitet >= $kapacitet
";


//ako polje za destinaciju nije prazno dodajemo uslov za destinaciju u WHERE   
if(!empty($adresa)){
    $upit .= " AND s.adresa_smestaja LIKE '%$adresa%'";}

//Ukoliko je odabran tip, dodaje se uslov u WHERE    
if($tip != "Sve"){
    $upit .= " AND s.tip_smestaja = '$tip'";
}

$rez=mysqli_query($konekcija,$upit); //salje upit u bazu na izvrsavanje
?>

<html>
<head>
<meta charset="UTF-8">
<title>Rezultati pretrage</title>
<link rel="stylesheet" href="css/rezultat.css">
<style>
body {
    margin: 0;
    padding: 0;
    background: 
        linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
        url("slike/4.jpg") center/cover no-repeat;
    font-family: Arial, sans-serif;
}

.slika img {
    width: 100px;
    height: 50px;
    object-fit: cover;
    border-radius: 15px;
}



</style>
</head>

<body>

<div class="rezultati">

<?php
if(mysqli_num_rows($rez) > 0){

    while($row = mysqli_fetch_assoc($rez)){
        print "
        <div class='card'>

            <div class='slika'>
                <img src='{$row['slika']}' alt='Slika smeštaja'>
            </div>

            <div class='informacije'>
                <h3>{$row['naziv_jedinice']}</h3>
                <p>{$row['adresa_smestaja']}</p>
                <p>Tip: {$row['tip_smestaja']}</p>
                <p>Kapacitet: {$row['kapacitet']} osoba</p>
                <p>Broj noći: {$row['broj_noci']}</p>
            </div>

            <div class='akcija'>
                <p class='cena'>{$row['ukupna_cena']} €</p>
                <form action='rezervacija.php' method='post'>
                    <input type='hidden' name='sifra_jedinice' value='{$row['sifra_smestajne_jedinice']}'>
                    <input type='submit' value='Rezerviši' class='btn'>
                </form>
            </div>

        </div>
        ";
    }

} else {
    print "<p style='color:white;'>Nema rezultata za zadatu pretragu.</p>";
}
?>

</div>

</body>
</html>


