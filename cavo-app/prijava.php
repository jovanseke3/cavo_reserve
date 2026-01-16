<?php

session_start();
//konekcija 
$host="localhost";
$user="root";
$password="";
$db="cavo_reserve";
$konekcija=mysqli_connect($host,$user,$password,$db);

//porverava da li su email i lozinka uneti, preko post metoda
if(
   !empty(filter_input(INPUT_POST,'email')) &&
   !empty(filter_input(INPUT_POST,'lozinka'))
){
    // uzimamo podatke i čistimo ih od neželjenih karaktera
    $email=mysqli_real_escape_string($konekcija,filter_input(INPUT_POST, 'email')); // uzimamo podatke i čistimo ih od 
    $lozinka=mysqli_real_escape_string($konekcija,filter_input(INPUT_POST, 'lozinka'));

    $_SESSION['email']=$email;  // pamtimo podatke za kasnije
    $_SESSION['lozinka']=$lozinka; 
    $_SESSION['sifra_klijenta']=$sifra_klijenta;
    
    // preko upita gledamo da li postoji klijent sa tim email-om i lozinkom
    $upit = "
        SELECT sifra_klijenta, email
        FROM klijent
        WHERE email='$email' AND lozinka='$lozinka'
    ";
     //bazi podataka se šalje upit i izvršava se
    $rez = mysqli_query($konekcija, $upit);

    if(mysqli_num_rows($rez) == 1){   // ukoliko je upit vratio tačno jedan red

        $red = mysqli_fetch_assoc($rez); // uzima se red iz rezultata i pretvara u asocijativni niz
        $_SESSION['sifra_klijenta'] = $red['sifra_klijenta'];  // iz reda izvlacimo sifru i email kojaa se pamti do kraja sesije
        $_SESSION['email'] = $red['email'];

        header("Location: pocetna.html"); //klijenta preusmeravamo da sledecu stranicu
        exit(); // i zaustavljamo dalje izvršavanje koda
    } else {
        echo "
            <script>
                alert('Pogrešno ste uneli email ili lozinku!');
                window.location.href = 'prijava.php';
            </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Prijava</title>
    <link rel="stylesheet" href="css/prijava.css">
    <style>
        body {
        /* POZADINSKA SLIKA */
            background-image: 
                linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
                url("slike/4.jpg");
            background-size: cover;
            background-position: center;}
    </style>
</head>
<body>

<div class="login-container">
    <h2>Prijava</h2>

    <form action="prijava.php" method="post">
        <label>Email</label>
        <input type="email" name="email" placeholder="Unesi email" required>

        <label>Lozinka</label>
        <input type="password" name="lozinka" placeholder="Unesi lozinku" required>

        <button type="submit">Uloguj se</button>
    </form>

    <div class="register-text">
        Nemate nalog? <a href="registracija.php">Registrujte se</a>
    </div>
</div>

</body>
</html>