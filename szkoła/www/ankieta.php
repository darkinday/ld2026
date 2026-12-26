<?php
session_start();
$polaczenie = mysqli_connect("localhost", "root", "", "szkola");

if (isset($_POST['przedmiot'])) {
    $przedmiot = $_POST['przedmiot'];
    $nauczyciel = $_POST['nauczyciel'];
    $godziny = $_POST['godziny'];
    $data = $_POST['data'];
    $lubi = isset($_POST['lubi']) ? 1 : 0;

    $sql = "INSERT INTO Ankieta (Ulubiony_przedmiot, Ulubiony_nauczyciel, Godziny_w_domu, Data_przyjscia, Lubi_szkole)
            VALUES ('$przedmiot', '$nauczyciel', $godziny, '$data', $lubi)";
    mysqli_query($polaczenie, $sql);

    echo "<h3>wyslano</h3>";
}

$przedmioty = mysqli_fetch_all(mysqli_query($polaczenie, "SELECT Nazwa FROM Przedmiot"), MYSQLI_ASSOC);

$id = $_SESSION['userid'];
$wynik = mysqli_query($polaczenie, "SELECT avatar_url FROM konta WHERE userid = $id");
$wiersz = mysqli_fetch_assoc($wynik);
$avatar = $wiersz['avatar_url'];
?>

<header>
    <?php if ($avatar) { ?>
        <img src="<?php echo $avatar; ?>" width="50" height="50" style="float: right">
    <?php } ?>
</header>


<a href="zadanie_php_wyswietl_tabele.php">powrot</a>
<h1>ankieta ucznia</h1>

<form method="post" action="ankieta.php">
    ulubiony przedmiot:
    <select name="przedmiot">
        <?php
        foreach ($przedmioty as $p) {
            echo "<option value='" . $p['Nazwa'] . "'>" . $p['Nazwa'] . "</option>";
        }
        ?>
    </select>
    <br><br>

    ulubiony nauczyciel:
    <input type="text" name="nauczyciel">
    <br><br>

    ile godzin sie uczysz:
    <input type="number" name="godziny" min="0">
    <br><br>

    data przyjscia do szkoly:
    <input type="date" name="data">
    <br><br>

    czy lubisz swoja szkole:
    <input type="checkbox" name="lubi" value="1"> Tak
    <br><br>

    <input type="submit" value="Wyślij">
</form>
