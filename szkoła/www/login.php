<?php
$polaczenie = mysqli_connect("localhost", "root", "", "szkola");
?>

<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>zaloguj sie</title>
    <style>
        body {background-color: #242424;color: white;margin: 0;padding: 10px;}
        a {color:lightblue} a:visited {color:lightblue}
    </style>
</head>
<body>
<a href="zadanie_php_wyswietl_tabele.php">Powrot</a>
<form method="POST">
    <label for="username">Username</label>
    <input type="text" name="username" id="username" required><br>

    <label for="password">Password</label>
    <input type="password" name="password" id="password" required>
    <button type="submit">zaloguj</button>
</form>
</body>
</html>

<?php

if (isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = hash("sha256", $_POST['password']);
    session_start();

    $sql = "select * from konta where username = '$username';";
    $query = mysqli_query($polaczenie, $sql);
    $result= mysqli_fetch_assoc($query);

    if ($result && $password == $result['password']) {
        $_SESSION['userid'] = $result['userid'];
        $_SESSION['sudo'] = $result['sudo'];
        Header("Location: zadanie_php_wyswietl_tabele.php");
    } else {
        echo "<p>bledne dane logowania</p>";
    }

}

?>
