<?php

$polaczenie = mysqli_connect("localhost", "root", "", "szkola");
session_start();
?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raport: Przedmioty i ilość klas</title>
    <style>
        th, td {
            border: 1px solid black;
        }
    </style>
</head>
<body>

        <table>
            <tr>
                <th>przedmiot</th>
                <th>ilosc klas</th>
            </tr>
            <?php
            $query = "SELECT p.nazwa, COUNT(kp.Klasa_ID) AS ilosc_klas FROM Przedmiot p 
                      LEFT JOIN Klasa_Przedmiot kp ON p.ID = kp.Przedmiot_ID
                      GROUP BY p.ID, p.nazwa;";

            $wynik = mysqli_query($conn, $query);

                while ($row = mysqli_fetch_assoc($wynik)) {
                    echo "<tr>";
                    echo "<td>" . $row['nazwa'] . "</td>";
                    echo "<td>" . $row['ilosc_klas'] . "</td>";
                    echo "</tr>";
            }
            ?>
        </table>
</body>
</html>
<?php
$conn->close();
?>