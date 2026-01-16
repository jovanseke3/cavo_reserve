<?php

session_start();
//konekcija 
$host="localhost";
$user="root";
$password="";
$db="cavo_reserve";
$konekcija=mysqli_connect($host,$user,$password,$db);

//proveravamo da li je korisnik prijavljen, ako nije vraća ga automatski na prijava.php i ne izvršava dalje kod
if(!isset($_SESSION['sifra_klijenta'])){
    header("Location: prijava.php");
    exit();
}

//proveravamo da li je doslo iz rezulataa, ako nije vraćamo ga na stranicu pocetna.php
if(!isset($_POST['sifra_jedinice'])){
    header("Location: pocetna.html");
    exit();
}

//sačuvani podaci
$sifra_klijenta = $_SESSION['sifra_klijenta'];
$dolazak = $_SESSION['dolazak'];
$odlazak = $_SESSION['odlazak'];
$broj_gostiju = $_SESSION['broj_gostiju'];

$sifra_jedinice = mysqli_real_escape_string($konekcija,$_POST['sifra_jedinice']);

//uzimimo podatke o klijentu koji ce nam trebati za rezervaciju
$upit_klijent = "
SELECT ime_prezime, email, broj_telefona
FROM klijent
WHERE sifra_klijenta = '$sifra_klijenta' 
";
$rez1 = mysqli_query($konekcija, $upit_klijent);
$klijent = mysqli_fetch_assoc($rez1);

//uzimamo podatke o smestaju koji ce nam trebati takodje za rezervaciju
$upit_smestaj = "
SELECT sj.naziv_jedinice, sj.cena, sj.kapacitet, sj.slika,
       s.adresa_smestaja, s.tip_smestaja
FROM smestajna_jedinca sj
JOIN smestaj s
ON sj.sifra_smestaja = s.sifra_smestaja
WHERE sj.sifra_smestajne_jedinice = '$sifra_jedinice'
";
$rez2 = mysqli_query($konekcija, $upit_smestaj);
$smestaj = mysqli_fetch_assoc($rez2);

// računamo broj noći i ukupnu cenu preko php
$broj_noci = (strtotime($odlazak) - strtotime($dolazak)) / (60*60*24);
$ukupna_cena = $broj_noci * $smestaj['cena'];

// ukoliko klijent odluci da odustane od rezervacije vraćamo ga na rezultat.php
if(isset($_POST['odustani'])){
    header("Location: rezultat.php");
    exit();
}

// Ukoliko klijent klikne na dugme potvrdi 
if(isset($_POST['potvrdi'])){

    //generisemo sifru rezervacije koju cemo kasnije insertovati u tabelu
    $upitSifraR="SELECT MAX(CAST(SUBSTRING(sifra_rezervacije,2) AS UNSIGNED)) AS maxbroj FROM rezervacija";
    $rezMax = mysqli_query(
        $konekcija, $upitSifraR);
    $red = mysqli_fetch_assoc($rezMax);
    $novi = $red['maxbroj'] + 1;
    $sifra_rezervacije = "R".str_pad($novi,3,"0",STR_PAD_LEFT);
    $datum_rezervacije = date("Y-m-d"); // Trenutni datum nam daje u tom formatu kao string
    $status = "Na cekanju"; // status će biti na čekanju dok se ne potvrdi uplata rezrvacije

    $insert = "
    INSERT INTO rezervacija
    (sifra_rezervacije, sifra_klijenta, sifra_smestajne_jedinice,
     datum_prijavljivanja, datum_odlaska, broj_gostiju,
     datum_rezervacije, status_rezervacije)
    VALUES
    ('$sifra_rezervacije','$sifra_klijenta','$sifra_jedinice',
     '$dolazak','$odlazak','$broj_gostiju',
     '$datum_rezervacije','$status')
    ";
    $rezultatic=mysqli_query($konekcija, $insert);

    //Ažuriramo podatke u tabeli smestajna jedinica da je smestaj sada rezervisan
    
    $updatesj="UPDATE smestajna_jedinca
         SET status_jedinice='Rezervisano'
         WHERE sifra_smestajne_jedinice='$sifra_jedinice'";

    $rezi=mysqli_query($konekcija,$updatesj);
    $_SESSION['sifra_rezervacije'] = $sifra_rezervacije;
    header("Location: uplata.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
<meta charset="UTF-8">
<title>Rezervacija</title>
<link rel="stylesheet" href="css/rezervacija.css">
<style>
body{
    margin:0;
    background:
        linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.45)),
        url("slike/4.jpg") center/cover no-repeat;
    font-family: Arial;
}

</style>
</head>

<body>

<div class="container">

    
    <div class="box">
        <h2>Podaci o klijentu</h2>
        <p><b>Ime:</b> <?php echo $klijent['ime_prezime']; ?></p>
        <p><b>Email:</b> <?php echo $klijent['email']; ?></p>
        <p><b>Telefon:</b> <?php echo $klijent['broj_telefona']; ?></p>
    </div>

    
    <div class="box">
        <h2>Detalji rezervacije</h2>

        <img src="<?php echo $smestaj['slika']; ?>">

        <p><b>Smeštaj:</b> <?php echo $smestaj['naziv_jedinice']; ?></p>
        <p><b>Adresa:</b> <?php echo $smestaj['adresa_smestaja']; ?></p>
        <p><b>Tip:</b> <?php echo $smestaj['tip_smestaja']; ?></p>
        <p><b>Broj noći:</b> <?php echo $broj_noci; ?></p>

        <h3>Ukupna cena: <?php echo $ukupna_cena; ?> €</h3>

        <form method="post">
            <input type="hidden" name="sifra_jedinice"
                   value="<?php echo $sifra_jedinice; ?>">
            <button type="submit" name="potvrdi" class="potvrdi">Potvrdi</button>
            <button type="submit" name="odustani" class="odustani">Odustani</button>
        </form>
    </div>

</div>

</body>
</html>