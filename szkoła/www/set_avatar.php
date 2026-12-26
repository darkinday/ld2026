<?php
session_start();

if(!$_SESSION['userid']) {
    header('Location: zadanie_php_wyswietl_tabele.php');
}

$polaczenie = mysqli_connect("localhost", "root", "", "szkola");
$id = $_SESSION['userid'];

if (isset($_FILES['avatar'])) {
    $nazwa = $_FILES['avatar']['name'];
    $sciezka = 'uploads/' . $nazwa;

    move_uploaded_file($_FILES['avatar']['tmp_name'], $sciezka);
    mysqli_query($polaczenie, "UPDATE konta SET avatar_url = '$sciezka' WHERE userid = $id");
}

$wynik = mysqli_query($polaczenie, "SELECT avatar_url FROM konta WHERE userid = $id");
$wiersz = mysqli_fetch_assoc($wynik);
$avatar = $wiersz['avatar_url'];
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zdjęcie profilowe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header style="float: right">
    <?php if ($avatar) { ?>
        <img src="<?php echo $avatar; ?>" width="50" height="50" alt="Avatar">
    <?php } ?>
</header>

<main>
    <h2>Ustaw zdjęcie profilowe</h2>
    <a href="zadanie_php_wyswietl_tabele.php">powrot</a><br><br>

    <form method="post" enctype="multipart/form-data">
        <input type="file" name="avatar" accept="image/*">
        <button type="submit">Prześlij</button>
    </form>
</main>

</body>
</html>