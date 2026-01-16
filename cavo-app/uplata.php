<?php
session_start();

// konekcija
$host="localhost";
$user="root";
$password="";
$db="cavo_reserve";
$konekcija=mysqli_connect($host,$user,$password,$db);

// provera sesije, moze je videti samo korisnik koji je ulogovan i ima rezervaciju koja je na cekanju 
if(!isset($_SESSION['sifra_rezervacije']) || !isset($_SESSION['sifra_klijenta'])){
    header("Location: pocetna.html");
    exit();
}
//sacuvani podaci iz sesije
$sifra_rezervacije = $_SESSION['sifra_rezervacije'];
$sifra_klijenta = $_SESSION['sifra_klijenta'];

// podaci o rezervaciji
$upit = "
SELECT r.*, sj.naziv_jedinice, sj.cena,
       s.adresa_smestaja,
       k.ime_prezime, k.email
FROM rezervacija r
JOIN smestajna_jedinca sj 
    ON r.sifra_smestajne_jedinice = sj.sifra_smestajne_jedinice
JOIN smestaj s 
    ON sj.sifra_smestaja = s.sifra_smestaja
JOIN klijent k 
    ON r.sifra_klijenta = k.sifra_klijenta
WHERE r.sifra_rezervacije = '$sifra_rezervacije'
";
// saljemo upit bazi podataka i na izvršenje
$rez = mysqli_query($konekcija,$upit);
$podaci = mysqli_fetch_assoc($rez); // čuva asoc. niz u promenljivoj

// broj noci i cena
$broj_noci = (strtotime($podaci['datum_odlaska']) - strtotime($podaci['datum_prijavljivanja'])) / (60*60*24);
$ukupna_cena = $broj_noci * $podaci['cena'];

// obrada uplate
if(isset($_POST['plati'])){

    $nacin = $_POST['placanje'];

    // ukoliko je izabran način uplate cavo card, koja je zapravo fiktivna kartica jer nismo povezani s bankom i prikazuje odbijanje transakcije
    if($nacin == "CavoCard"){

    // uzimamo sifru smestajne jedinice
    $upitJ = "
    SELECT sifra_smestajne_jedinice 
    FROM rezervacija 
    WHERE sifra_rezervacije='$sifra_rezervacije'
    ";
    $rezJ = mysqli_query($konekcija, $upitJ); // saljemo upit bazi podataka i na izvršavanje
    $redJ = mysqli_fetch_assoc($rezJ); // uzimamo jedan rezultat iz asocijativnog niza 
    $sifra_jedinice = $redJ['sifra_smestajne_jedinice']; // uzimamo iz rezulatata podatak o sifri smestajne jedinice

    // vracamo status smestajne jedinice na Slobodno
    $update="UPDATE smestajna_jedinca
         SET status_jedinice='Slobodno'
         WHERE sifra_smestajne_jedinice='$sifra_jedinice'";
    $rez=mysqli_query($konekcija,$update
    );

    // brisemo rezervaciju
    $delete="DELETE FROM rezervacija 
         WHERE sifra_rezervacije='$sifra_rezervacije'";
    $rez2=mysqli_query($konekcija,$delete);

    unset($_SESSION['sifra_rezervacije']); //sluzi za brisanje sifre rezervacije iz memorije
                                            //brise vrednost iz sesije i korisnik vise nema aktivnu rezervaciju
                                            //I sistem vise ne smatra da postoji započeta rezervacija
    echo "
    <script>
        alert('Transakcija je odbijena. Rezervacija je obrisana, smeštaj je ponovo slobodan.');
        window.location.href = 'pocetna.html';
    </script>
    ";
    exit();
}

    // Ako je odabrano bilo sta drugo, upata je uspesna
    // generisemo sifru uplate
    $upitMax="SELECT MAX(CAST(SUBSTRING(sifra_uplate,2) AS UNSIGNED)) AS maxbroj FROM uplata";
    $rezMax = mysqli_query($konekcija, $upitMax); //saljemo upit u bazu i na izvrsenje
    $novi = $red['maxbroj'] + 1; // dodajemo 1 na maksimalan broj iz baze 
    $sifra_uplate = "U".str_pad($novi,3,"0",STR_PAD_LEFT); //pravimo sifru uplate

    $datum_uplate = date("Y-m-d"); //trenutni datum
    $status_uplate = "Plaćeno";
    //insertujemo podatke u tabelu plata
    $insert_uplata = "
    INSERT INTO uplata
    (sifra_uplate, sifra_rezervacije, iznos, datum_uplate, nacin_uplate, status_uplate)
    VALUES
    ('$sifra_uplate', '$sifra_rezervacije', '$ukupna_cena', '$datum_uplate', '$nacin', '$status_uplate' )
    ";
    $rezz=mysqli_query($konekcija, $insert_uplata); // salje se insert u bazu i na izvršavanje

    // update statusa rezervacije
    $updaterezz="UPDATE rezervacija
         SET status_rezervacije='Rezervisano'
         WHERE sifra_rezervacije='$sifra_rezervacije'";
    $queryrez=mysqli_query($konekcija, $updaterezz);

    echo "
    <script>
        alert('Vaš smeštaj je uspešno plaćen i rezervisan!');
        window.location.href = 'moje_rezervacije.php';
    </script>
    ";
    exit();
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
<meta charset="UTF-8">
<title>Uplata</title>
<style>
body{
    background: linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.45)),
                url("slike/4.jpg") center/cover no-repeat;
    font-family: Arial;
}
.container{
    width:60%;
    margin:120px auto;
    padding:30px;
    background: rgba(255,255,255,0.25);
    backdrop-filter: blur(12px);
    border-radius:20px;
    color:#fff;
}
button{
    margin-top:20px;
    padding:10px 18px;
    border:none;
    border-radius:8px;
    background:#0066ff;
    color:white;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="container">
    <h2>Podaci o uplati</h2>

    <p><b>Klijent:</b> <?php echo $podaci['ime_prezime']; ?></p>
    <p><b>Email:</b> <?php echo $podaci['email']; ?></p>
    <p><b>Smeštaj:</b> <?php echo $podaci['naziv_jedinice']; ?></p>
    <p><b>Adresa:</b> <?php echo $podaci['adresa_smestaja']; ?></p>
    <p><b>Ukupna cena:</b> <?php echo $ukupna_cena; ?> €</p>

    <form method="post">
        <p>Način plaćanja:</p>
        <select name="placanje" required>
            <option value="Visa">Visa</option>
            <option value="Mastercard">Mastercard</option>
            <option value="Debit">Debit</option>
            <option value="PayPal">PayPal</option>
            <option value="CavoCard">CavoCard</option>
        </select>

        <br>
        <button type="submit" name="plati">Potvrdi plaćanje</button>
    </form>
</div>

</body>
</html>