<?php

session_start();
//konekcija 
$host="localhost";
$user="root";
$password="";
$db="cavo_reserve";
$konekcija=mysqli_connect($host,$user,$password,$db);


//uzimanje podataka i provera 
if(!empty(filter_input(INPUT_POST, 'ime')) &&
   !empty(filter_input(INPUT_POST, 'email')) &&
   !empty(filter_input(INPUT_POST, 'telefon')) &&
   !empty(filter_input(INPUT_POST, 'datum')) &&
   !empty(filter_input(INPUT_POST, 'lozinka1')) &&
   !empty(filter_input(INPUT_POST, 'lozinka2'))){
//uzimamo podatke i čistimo ih
$ime=mysqli_real_escape_string($konekcija,filter_input(INPUT_POST, 'ime'));
$email=mysqli_real_escape_string($konekcija,filter_input(INPUT_POST, 'email'));
$telefon=mysqli_real_escape_string($konekcija,filter_input(INPUT_POST, 'telefon'));
$datum=mysqli_real_escape_string($konekcija,filter_input(INPUT_POST, 'datum'));
$lozinka1=mysqli_real_escape_string($konekcija,filter_input(INPUT_POST, 'lozinka1'));
$lozinka2=mysqli_real_escape_string($konekcija,filter_input(INPUT_POST, 'lozinka2'));

//provera da li klijent ima vise od 18 godina 

//računamo koliko klijent ima godina, prima datum_rodjenja u obliku stringa i pretvara ga u timestamp
$godine = date('Y') - date('Y', strtotime($datum));

if($godine < 18){ //proveravamo da li kljent ima vise od 18 godina, ako nema dobija alert i izvrasavanje koda se prekida
    echo "
    <script>
-        alert('Morate imati najmanje 18 godina da biste se registrovali.');
        window.location.href='registracija.php';
    </script>
    ";
    exit();
}

// provera dužine lozinke
if(strlen($lozinka1) < 8){ //strlen vrača broj karaktera u stringu i proverava da li je veći od 8, ako nije izvršava se sledeće
    echo "<center>Lozinka mora imati najmanje 8 karaktera.</center>";
    exit(); 
}
// Da li se lozinke poklapaju 
if($lozinka1 !== $lozinka2){
    print "Lozinke se ne poklapaju.";
    exit();
}

//pravljenje sifre klijenta automatki 
//uzimamo sve posle 3 karaktera, castujemo u nenegativan ceo broj i uzimamo maksimalnu vrednnost
$upit = "SELECT MAX(CAST(SUBSTRING(sifra_klijenta, 3) AS UNSIGNED)) AS max_broj FROM klijent";
$rez1 = mysqli_query($konekcija, $upit); //salje upit bazi podataka na izvršavanje
$red = mysqli_fetch_assoc($rez1); // uzima se red iz rezultata i pretvara u asocijativni niz

// Proveravamo da li smo dobili neki broj
if ($red['max_broj']) {
    $novi_broj = $red['max_broj'] + 1;
} else {
    // Ako je tabela prazna, krećemo od 1
    $novi_broj = 1;
}
// preko strpad dopunjavamo string do odredjene duzine, unosimo pormenljivu karaktera kji zelimo, 
// dodeljujemo duzinu do koje zelimo da dopunimo i karakter s kojim zelimo da se dopuni format 
$finalna_sifra = "K-" . str_pad($novi_broj, 3, "0", STR_PAD_LEFT);


//proveravam da li postoji korisnik sa istim emailom

$upit1="SELECT * FROM klijent
        WHERE email='$email'";
$rez2=mysqli_query($konekcija,$upit1);

//ako nema korisnika s istom emailom
if(mysqli_num_rows($rez2) == 0){
    
    $upit2 = "INSERT INTO klijent(sifra_klijenta, ime_prezime, broj_telefona, email, datum_rodjenja, lozinka)
              VALUES ('$finalna_sifra','$ime','$telefon', '$email','$datum','$lozinka1')";
    $rez3 = mysqli_query($konekcija, $upit2);

    if($rez3){ 
        
        echo '<script>
        alert("Uspešno ste kreirali nalog!!");
        window.location.href = "prijava.php";
        </script>';
        exit();
    } else {
        
        print "Greška pri upisu u bazu";
    }

} else {
    echo '<script>
        alert("Već imate nalog sa ovim emailom!!!!");
        window.location.href = "prijava.php";
        </script>';
        exit();
}
   }
?>
<!DOCTYPE html>
<html lang="sr">
<head>
<meta charset="UTF-8">
<title>Registracija</title>
<link rel="stylesheet" href="css/registracija.css">
<style>
    body {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    background: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url("slike/3.jpg") center/cover no-repeat;
}
</style>
</head>
<body>

<div class="register-container">
    <h2>Registracija</h2>

    <form action="registracija.php" method="post">
        <div class="field">
            <label>Ime i prezime</label>
            <input type="text" name="ime" placeholder="Ime Prezime" required>
        </div>

        <div class="field">
            <label>Email adresa</label>
            <input type="email" name="email" placeholder="npr. ime@email.com" required>
        </div>

        <div class="field">
            <label>Broj telefona</label>
            <input type="tel" name="telefon" placeholder="+381 6x xxx xxxx" required>
        </div>

        <div class="field">
            <label>Datum rođenja</label>
            <input type="date" name="datum" required>
        </div>

        <div class="row">
            <div class="field">
                <label>Lozinka</label>
                <input type="password" name="lozinka1" placeholder="Unesi lozinku" required>
            </div>

            <div class="field">
                <label>Ponovi lozinku</label>
                <input type="password" name="lozinka2" placeholder="Ponovi lozinku" required>
            </div>
        </div>

        <button type="submit">Registruj se</button>
    </form>

    <div class="login-text">
        Već imate nalog? <a href="prijava.php">Prijavite se</a>
    </div>
</div>
<script src="js/registracija.js"></script>
</body>
</html>