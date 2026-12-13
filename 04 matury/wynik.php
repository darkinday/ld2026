<?php 
    $polaczenie = mysqli_connect('localhost', 'root', "", 'obuwie');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>matura</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>system informacji dla maturzystow</h1>
    </header>
    <aside>
        <img src="ma.jpg" alt="matura">
        <img src="tu.jpg" alt="matua">
        <img src="ra.jpg" alt="matua">
    </aside>
    <section>
        <?php
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            echo "<h2>" . $_GET['imie'] . " " .  $_GET['nazwisko'];
            $sql = "SELECT rok, sesja, przedmiot, punkty FROM arkusz JOIN wynik ON arkusz.symbol = wynik.symbol WHERE wynik.maturzysta_id = $id;";
            $wynik = mysqli_fetch_all(mysqli_query($polaczenie, $sql));
            foreach ($wynik as $dane) {
                echo "<h3>" . $dane[0] . " " . $dane[1] . "</h3>";
                echo "<p>" . $dane[2] . ": " . $dane[3] . "<p>";
            }
        }
        ?> 
    </section>
    <section>
        <figure class="blok">
            <h4>przedmioty</h4>
            <?php
                $sql = "SELECT przedmiot FROM arkusz GROUP BY przedmiot;";
                $wynik = mysqli_fetch_all(mysqli_query($polaczenie, $sql));
                echo "<p>" . $wynik[0][0] . " ". $wynik[1][0] . " ". $wynik[2][0] . " ". $wynik[3][0] . "</p>";
            ?>  
        </figure>
        <figure class="blok">
            <h4>lata</h4>
            <?php
                $sql = "SELECT min(rok), max(rok) FROM arkusz;";
                $wynik = mysqli_fetch_all(mysqli_query($polaczenie, $sql));
                echo "<p>" . $wynik[0][0] . " - ". $wynik[0][1] . "</p>";
            ?>
        </figure>
        <figure class="blok">
            <h4>najlepszy wynik</h4>
            <?php
                $sql = "SELECT id, avg(punkty) as wynik FROM wynik GROUP BY id ORDER BY avg(punkty) DESC LIMIT 1;";
                $wynik = mysqli_fetch_all(mysqli_query($polaczenie, $sql));
                echo "<p>" . $wynik[0][1] . "%" . "</p>";
            ?>  
        </figure>
        <figure class="blok">
            <h4>najgorszy wynik</h4>
            <?php
                $sql = "SELECT id, avg(punkty) as wynik FROM wynik GROUP BY id ORDER BY avg(punkty) ASC LIMIT 1;";
                $wynik = mysqli_fetch_all(mysqli_query($polaczenie, $sql));
                echo "<p>" . $wynik[0][1] . "%" . "</p>";
            ?>    
        </figure>
    </section>
    <footer>
        strone wykonal: MANGMANGMANGO
    </footer>
</body>
</html>