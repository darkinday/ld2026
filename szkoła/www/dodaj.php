<?php
session_start();

$polaczenie = mysqli_connect("localhost", "root", "", "szkola");

if(isset($_POST['imie'])) {
    $imie = $_POST['imie'];
    $nazwisko = $_POST['nazwisko'];
    $rocznik = $_POST['rocznik'];
    $wychowawca = $_POST['wychowawca'];
    $kierunek = $_POST['kierunek'];
    $kodPocztowy = $_POST['kod_pocztowy'];

    $stmt = mysqli_prepare($polaczenie, "insert into Uczen (Imie, Nazwisko, Rocznik, Wychowawca, Kierunek, KodPocztowy) VALUES (?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "ssisss", $imie, $nazwisko, $rocznik, $wychowawca, $kierunek, $kodPocztowy);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: zadanie_php_wyswietl_tabele.php");
    exit();

}
?>

<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>dodanie ucznia</title>
</head>
<body>
<?php
$id = $_SESSION['userid'];
$wynik = mysqli_query($polaczenie, "SELECT avatar_url FROM konta WHERE userid = $id");
$wiersz = mysqli_fetch_assoc($wynik);
$avatar = $wiersz['avatar_url'];
?>

<header>
    system szkola
    <?php if ($avatar) { ?>
        <img src="<?php echo $avatar; ?>" width="50" height="50" style="float: right">
    <?php } ?>
</header>

<form method="POST">
    imie:
    <input type="text" name="imie" required><br>
    nazwisko:
    <input type="text" name="nazwisko" required><br>
    rocznik:
    <input type="number" name="rocznik" min="1900" max="2100" required><br>
    wychowawca:
    <input type="text" name="wychowawca" required><br>
    kierunek:
    <input type="text" name="kierunek" required><br>
    kod pocztowy:
    <input type="text" name="kod_pocztowy" required pattern="[0-9]{2}-[0-9]{3}" title="Kod pocztowy powinien mieć format 00-000"><br>


    <button type="submit">dodaj</button>
    <a href="zadanie_php_wyswietl_tabele.php">Powrót</a>
</form>
</body>
</html>