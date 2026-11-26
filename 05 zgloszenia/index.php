<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>zgloszenia</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>zgloszenia wydarzen</h1>
    </header>
    <main>
        <section>
            <h2>personel</h2>
            <form action="index.php" method="post">

                <label for="policjant">policjant</label>
                <input type="radio" name="rola"  for="rola" checked="checked" value="policjant">

                <label for="ratownik">ratownik</label>
                <input type="radio" name="rola" for="rola" value="ratownik">
                <button type="submit"> pokaz </button>

            </form>
                <?php
                    $polaczenie = mysqli_connect("localhost", "root", "", "zgloszenia");
                    if (isset($_POST["rola"])) {
                        $rola = $_POST["rola"];
                        $sql = "select id, imie, nazwisko from personel where status = '$rola';";
                        $wynik = mysqli_fetch_all(mysqli_query($polaczenie, $sql));
                        echo "<h1>wybrano opcje: $rola</h2>";
                    
                ?>
                <table>
                <tr>
                    <th>id</th>
                    <th>imie</th>
                    <th>nazwisko</th>
                </tr>

                    <?php
                        foreach ($wynik as $osoba) {
                            echo "<tr>";
                            echo "<td>" . $osoba["0"] . "</td>";
                            echo "<td>" . $osoba["1"] . "</td>";
                            echo "<td>" . $osoba["2"] . "</td>";
                            echo "</tr>";
                        } }
                        
                    ?>
            </table>
        </section>
        <section>
            <h2>nowe zgloszenie</h2>
            <ul>
                <?php
                    $sql = "select personel.nazwisko, personel.id from personel left join rejestr on personel.id = rejestr.id_personel where rejestr.id_personel is null;";
                    $wynik = mysqli_fetch_all(mysqli_query($polaczenie, $sql));
                    foreach ($wynik as $personel) {
                        echo "<li>" . $personel[1] . " " . $personel[0] . "</li>";
                    }
                ?>
            </ul>
            <form action="index.php" method="post">
                <label for="id"> wybierz id osoby z listy</label>
                <input type="number" name="id" id="id">
                <button type="submit">dodaj zgloszenie</button>
            </form>
                <?php
                    if (isset($_POST["id"])) {
                        $id_zapytanie = $_POST["id"];
                        $sql = "insert into rejestr (id_personel, id_pojazd, data) values ($id_zapytanie,14, now())";
                        mysqli_query($polaczenie, $sql);
                    }
                ?>
        </section>
    </main>
    <footer>
        <p>strone wykonal: mangomangomango</p>
    </footer>
</body>
</html>