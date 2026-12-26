<?php
session_start();

if ($_SESSION['sudo'] !== "1") {
    Header("Location: zadanie_php_wyswietl_tabele.php");
}

$polaczenie = mysqli_connect("localhost", "root", "", "szkola");

$sql = "SELECT * from Uczen join Uczen_dane_osobowe on Uczen.ID = Uczen_dane_osobowe.Uczen_ID";
$wynik = mysqli_query($polaczenie, $sql);

$tabela = mysqli_fetch_all($wynik, MYSQLI_ASSOC);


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


echo "<a href='zadanie_php_wyswietl_tabele.php'>Powrót</a>";

echo "<style> th, td { border: 1px solid black; }
</style>
";

echo "<table>";

echo "<tr>
<th>ID</th>
<th>Imie</th>
<th>Nazwisko</th>
<th>Rocznik</th>
<th>Wychowawca</th>
<th>Kierunek</th>
<th>PESEL</th>
<th>Adres</th>
<th>Telefon rodzica</th>
</tr>";

foreach ($tabela as $wiersz) {
    echo "<tr>";
    echo "<td>" . $wiersz["ID"] . "</td>";
    echo "<td>" . $wiersz["Imie"] . "</td>";
    echo "<td>" . $wiersz["Nazwisko"] . "</td>";
    echo "<td>" . $wiersz["Rocznik"] . "</td>";
    echo "<td>" . $wiersz["Wychowawca"] . "</td>";
    echo "<td>" . $wiersz["Kierunek"] . "</td>";
    echo "<td>" . $wiersz["pesel"] . "</td>";
    echo "<td>" . $wiersz["adres"] . "</td>";
    echo "<td>" . $wiersz["telefon_rodzica"] . "</td>";
    echo "</tr>";
}

echo "</table>";

?>


