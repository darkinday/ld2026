<?php
$polaczenie = mysqli_connect("localhost", "root", "", "szkola");
session_start();
$sql = "SELECT * FROM Uczen join Klasa on Uczen.Klasa_ID = Klasa.ID where Klasa_ID=1";

$wynik = mysqli_query($polaczenie, $sql);
$tabela = mysqli_fetch_all($wynik, MYSQLI_ASSOC);

echo "<style> th, td { border: 1px solid black; }</style>";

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
    echo "</tr>";
}

echo "</table>";