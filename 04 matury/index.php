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
        <h3>wybierz ucznia z listy</h3>
        <?php
            $sql = "SELECT id, imie, nazwisko FROM maturzysta WHERE szkola = 'T3' order by nazwisko asc;";
            $wynik = mysqli_fetch_all(mysqli_query($polaczenie, $sql));
            foreach ($wynik as $maturzysta) {
                $id = $maturzysta[0];
                $imie = $maturzysta[1];
                $nazwisko = $maturzysta[2];
                echo "<a href='wynik.php?id=$id&imie=$imie&nazwisko=$nazwisko'>" . $id . '. ' . $imie . ' ' . $nazwisko . "</a>" . "<br>";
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