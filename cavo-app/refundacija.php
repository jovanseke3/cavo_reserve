<?php
session_start();

//konekcija
$host="localhost";
$user="root";
$password="";
$db="cavo_reserve";
$konekcija=mysqli_connect($host,$user,$password,$db);

//provera da li je klijent prijavljen
if(!isset($_SESSION['sifra_klijenta'])){
    header("Location: prijava.php");
    exit();
}
//sacuvani podaci
$sifra_klijenta = $_SESSION['sifra_klijenta'];

//izlistava nam otkazane rezervacije
$listarefund="
SELECT r.sifra_rezervacije, r.datum_prijavljivanja, r.datum_odlaska,
       u.iznos, u.status_uplate,
       sj.naziv_jedinice,
       s.adresa_smestaja
FROM rezervacija r
JOIN uplata u 
    ON r.sifra_rezervacije = u.sifra_rezervacije
JOIN smestajna_jedinca sj 
    ON r.sifra_smestajne_jedinice = sj.sifra_smestajne_jedinice
JOIN smestaj s 
    ON sj.sifra_smestaja = s.sifra_smestaja
WHERE r.sifra_klijenta = '$sifra_klijenta'
AND r.status_rezervacije = 'Otkazano'
AND u.status_uplate <> 'Refundirano'
";
$rezervacije = mysqli_query($konekcija,$listarefund);

//obrada refundacije, proverava da li je kliknuto dugme potvrdi refundaciju i da li je čekirana 
if(isset($_POST['refund']) && isset($_POST['sifra_rezervacije'])){

    $sifra = mysqli_real_escape_string($konekcija, $_POST['sifra_rezervacije']);

    //upit za podatke o rezervaciji i uplati 
    $upit = "
    SELECT r.datum_prijavljivanja, u.sifra_uplate, u.iznos
    FROM rezervacija r
    JOIN uplata u ON r.sifra_rezervacije = u.sifra_rezervacije
    WHERE r.sifra_rezervacije = '$sifra'
    AND r.status_rezervacije = 'Otkazano'
    ";

    $rez = mysqli_query($konekcija, $upit);
    $red = mysqli_fetch_assoc($rez); 

    if(!$red){
        echo "<script>
            alert('Nemate pravo na refundaciju za ovu rezervaciju.');
            window.location.href='refundacija.php';
        </script>";
        exit();
    }

    // provera uslova 24 sata
    $danas = time();
    $dolazak = strtotime($red['datum_prijavljivanja']);
    $razlika = ($dolazak - $danas) / 3600;

    if($razlika < 24){
        echo "<script>
            alert('Na osnovu pravilnika, refundacija nije moguća jer je ostalo manje od 24h do dolaska.');
            window.location.href='refundacija.php';
        </script>";
        exit();
    }

    //generisemo sifru refunadacije
    $maxupit="SELECT MAX(CAST(SUBSTRING(sifra_refundacije,2) AS UNSIGNED)) AS maxbroj 
         FROM refundacija";
    $max = mysqli_query($konekcija,$maxupit);

    $m = mysqli_fetch_assoc($max);
    $novi = $m['maxbroj'] + 1;

    $sifra_ref = "F".str_pad($novi,3,"0",STR_PAD_LEFT);
    $datum = date("Y-m-d");

    //insert podataka u refundaciju
    $insert = "INSERT INTO refundacija 
               (sifra_refundacije, sifra_uplate, iznos_refunacije, datum_refundacije)
               VALUES 
               ('$sifra_ref', '{$red['sifra_uplate']}', '{$red['iznos']}', '$datum')";

   $rezinsert = mysqli_query($konekcija, $insert);

    //ažuriranje statusa uplate
    $updateUpit="UPDATE uplata 
         SET status_uplate='Refundirano'
         WHERE sifra_uplate='{$red['sifra_uplate']}'";
    $rezupdate=mysqli_query($konekcija, $updateUpit);

    echo "<script>
        alert('Uspešno ste podneli zahtev za refundaciju. Novac će vam biti vraćen na račun u najkraćem mogućem roku.');
        window.location.href='moje_rezervacije.php';
    </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
<meta charset="UTF-8">
<title>Refundacija</title>
<link rel="stylesheet" href="css/refundacija.css">
<style>
body{
    margin:0;
    font-family: Arial;
    background:
        linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.45)),
        url("slike/4.jpg") center/cover no-repeat;
    color:#fff;
}


</style>
</head>

<body>

<header>
    <img src="slike/cavologo-removebg-preview.png">
    <nav>
        <ul>
            <li><a href="pocetna.html">Početna</a></li>
            <li><a href="otkazivanje.php">Otkazivanje</a></li>
            <li><a href="refundacija.php">Refundacija</a></li>
            <li><a href="moje_rezervacije.php">Moje rezervacije</a></li>
        </ul>
    </nav>
</header>

<div class="container">

<h2>Refundacija rezervacije</h2>

<p>
<b>Izaberite jednu otkazanu rezervaciju za koju želite da podnesete zahtev za refundaciju.</b><br>
Refundacija je moguća isključivo za rezervacije koje su otkazane i za koje je ostalo više od 24 časa do planiranog datuma dolaska.<br>
<i>Dozvoljeno je čekirati samo jednu rezervaciju.</i>
</p>

<form method="post">

<?php
if(mysqli_num_rows($rezervacije)>0){

    while($r = mysqli_fetch_assoc($rezervacije)){

        $d1 = date("d.m.Y", strtotime($r['datum_prijavljivanja']));
        $d2 = date("d.m.Y", strtotime($r['datum_odlaska']));
        $noci = (strtotime($r['datum_odlaska']) - strtotime($r['datum_prijavljivanja'])) / 86400;

        echo "
        <div class='rez-row'>
            <input type='checkbox' 
                   name='sifra_rezervacije' 
                   value='{$r['sifra_rezervacije']}' 
                   class='refund-checkbox'>

            <span>
                <b>{$r['sifra_rezervacije']}</b> | 
                {$r['naziv_jedinice']} | 
                {$r['adresa_smestaja']} | 
                $d1 - $d2 | 
                {$noci} noći | 
                <b>{$r['iznos']} €</b>
            </span>
        </div>
        ";
    }

} else {
    echo "<p>Nemate otkazanih rezervacija koje ispunjavaju uslove za refundaciju.</p>";
}
?>

<br>
<button type="submit" name="refund">Podnesi zahtev</button>

</form>

</div>

<script>
const checkboxes = document.querySelectorAll('.refund-checkbox');

checkboxes.forEach(cb => {
    cb.addEventListener('change', function () {
        if (this.checked) {
            checkboxes.forEach(other => {
                if (other !== this) {
                    other.checked = false;
                }
            });
        }
    });
});
</script>

</body>
</html>