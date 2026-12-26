<?php
session_start();
?>

<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>szkola system</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

</body>
</html>

<?php
$polaczenie = mysqli_connect("localhost", "root", "", "szkola");

$sql = "SELECT * FROM Uczen";
$wynik = mysqli_query($polaczenie, $sql);

$tabela = mysqli_fetch_all($wynik, MYSQLI_ASSOC);

if (isset($_SESSION['userid'])) {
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
    <?php
}
?>



<?php


echo "<nav>";

if (isset($_SESSION['userid'])) {
    echo "<a href='logout.php'>wyloguj</a><br><br>";
} else {
    echo "<a href='login.php'>zaloguj sie</a> <br><br>";
    echo "<a href='register.php'>zarejestruj</a><br><br>";
}

if (isset($_SESSION['userid'])) {
    echo "<a href='dodaj.php'>dodaj ucznia</a> <br> <br>";

    echo "<a href='set_avatar.php'>avatar ustaw</a> <br> <br>";
}


if (isset($_SESSION['sudo']) && $_SESSION['sudo'] == "1") {
    echo "<a href='dane_uczniow.php' target='_blank'>dane uczniow</a> <br>";
    
}
if (isset($_SESSION['userid'])) {
    echo "<a href='dane_uzytkownika.php'>dane uzytkownika</a> <br> <br>";
}
// echo "<a href='uczniowie5ti.php' target='_blank'>uczniowie klasy 5ti z roku 2026</a> <br>";

// echo "<a href='przedmiotyklas.php' target='_blank'>przedmioty ilosci klas</a> <br>";
if (isset($_SESSION['userid'])) {
    echo "<a href='ankieta.php' target='_blank'>ankieta</a><br>";
}




echo "</nav>";

echo "<main>";
echo "<table>";

echo "<tr>
<th>ID</th>
<th>Imie</th>
<th>Nazwisko</th>
<th>Rocznik</th>
<th>Wychowawca</th>
<th>Kierunek</th>
</tr>";

foreach ($tabela as $wiersz) {
    echo "<tr>";
    echo "<td>" . $wiersz["ID"] . "</td>";
    echo "<td>" . $wiersz["Imie"] . "</td>";
    echo "<td>" . $wiersz["Nazwisko"] . "</td>";
    echo "<td>" . $wiersz["Rocznik"] . "</td>";
    echo "<td>" . $wiersz["Wychowawca"] . "</td>";
    echo "<td>" . $wiersz["Kierunek"] . "</td>";

    if (isset($_SESSION['userid'])) {
        echo "<td><a href='edytuj.php?id=" . $wiersz["ID"] . "'>Edytuj</a></td>";
    }
    if (isset($_SESSION['userid'])) {
        echo "<td><a href='usun.php?id=" . $wiersz["ID"] . "' onclick=\"return confirm('czy na pewno chcesz usunac');\">Usun</a></td>";
    }
    echo "</tr>";
}

echo "</table>";

echo "</main>";

echo "<footer>autor:123</footer>";


mysqli_close($polaczenie);




