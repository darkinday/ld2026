<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>zdrowy bazarek</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>zdrowy bazarek</h1>
    </header>
    <nav>
        <?php
            $polaczenie = mysqli_connect("localhost", "root", "", "bazar");
            $sql = "SELECT nazwa, plik FROM towar LIMIT 10";
            $wynik = mysqli_fetch_all(mysqli_query($polaczenie, $sql));
            foreach ($wynik as $wiersz) {
                echo "<img src='$wiersz[1]'>";
            }
            
        ?>
    </nav>
    <main>
        <aside>
            <img src="market.png" alt="bazarek">
        </aside>
        <section>
            <p>wybierz owoc ob warzywo i podaj wage</p>
            <form action="" method="post">
                <select name="wybor" id="wybor">
                    <?php
                        $sql= "SELECT id, nazwa FROM towar ";
                        $wynik = mysqli_fetch_all(mysqli_query($polaczenie, $sql));
                        foreach ($wynik as $wiersz) {
                            echo "<option value='$wiersz[0]'>$wiersz[1]</option>";
                        }
                    ?>
                    
                </select>
                <input type="number" name="waga" id="waga">
                <input type="submit" value="zamow">
            </form>
            <?php
            if (!empty($_POST["waga"])) {
                $wybor = $_POST['wybor'];
                $sql = "SELECT rodzaj,nazwa,cena FROM towar WHERE id = $wybor";
                $wynik = mysqli_fetch_all(mysqli_query($polaczenie, $sql),MYSQLI_ASSOC);
                $obliczona_cena = floatval( $wynik[0]['cena']) *  intval($_POST['waga']);
                echo "<p>" .  $wynik[0]['rodzaj'] . " " .  $wynik[0]["nazwa"] . " wartosc: " .  $obliczona_cena . "zł </p>";

            }
            ?>
        </section>
    </main>
    <footer>
        <p>strone opracowal mangomangomango</p>
    </footer>
</body>
</html>