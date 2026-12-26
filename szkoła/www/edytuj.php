<?php
session_start();
$polaczenie = mysqli_connect("localhost", "root", "", "szkola");

if (!isset($_SESSION['userid'])) {
    Header("Location: zadanie_php_wyswietl_tabele.php");
}

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $imie = $_POST['imie'];
    $nazwisko = $_POST['nazwisko'];
    $rocznik = $_POST['rocznik'];
    $wychowawca = $_POST['wychowawca'];
    $kierunek = $_POST['kierunek'];
    $kod_pocztowy = $_POST['kod_pocztowy'];

    mysqli_query($polaczenie, "UPDATE Uczen SET Imie='$imie', Nazwisko='$nazwisko', Rocznik='$rocznik', Wychowawca='$wychowawca', Kierunek='$kierunek', KodPocztowy='$kod_pocztowy' WHERE ID=$id");

    header("Location: zadanie_php_wyswietl_tabele.php");
    exit();
}

$id = $_GET['id'];
$wynik = mysqli_query($polaczenie, "SELECT * FROM Uczen WHERE ID = $id");
$uczen = mysqli_fetch_assoc($wynik);
?>

<link rel="stylesheet" href="style.css">

<h2>Edycja ucznia</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $uczen['ID']; ?>" required>

    Imię: <br>
    <input type="text" name="imie" value="<?php echo $uczen['Imie']; ?>" required><br><br>

    Nazwisko: <br>
    <input type="text" name="nazwisko" value="<?php echo $uczen['Nazwisko']; ?>" required><br><br>

    Rocznik: <br>
    <input type="number" name="rocznik" value="<?php echo $uczen['Rocznik']; ?>" min="1900" max="2100" required><br><br>

    Wychowawca: <br>
    <input type="text" name="wychowawca" value="<?php echo $uczen['Wychowawca']; ?>" required><br><br>

    Kierunek: <br>
    <input type="text" name="kierunek" value="<?php echo $uczen['Kierunek']; ?>" required><br><br>

    kod pocztowy: <br>
    <input type="text" value="<?php echo $uczen['KodPocztowy']; ?>" name="kod_pocztowy" required pattern="[0-9]{2}-[0-9]{3}" title="Kod pocztowy powinien mieć format 00-000"><br>

    <button type="submit">Zapisz</button>
    <a href="zadanie_php_wyswietl_tabele.php">Powrót</a>
</form>