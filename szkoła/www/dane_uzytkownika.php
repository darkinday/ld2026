<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "szkola");
?>

<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>dane uzytkownika</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <form method="get">
            <label for="users">Wybierz uzytkownika: </label>
            <select name="users" id="users">
            <?php
                $sql = 'select userid, username from konta where sudo != 1';
                $result = mysqli_fetch_all(mysqli_query($conn, $sql), MYSQLI_ASSOC);
                foreach ($result as $row) {
                    echo "<option value='".$row['userid']."'>".$row['username']."</option>";
                }
            ?>
            </select>
            <button type="submit">Wyswietl</button>
        </form>
        <section>
            <?php
                if (isset($_GET['users'])) {
                    $id = $_GET['users'];
//                    $condition = mysqli_fetch_row(mysqli_query($conn, "select sudo from konta where userid = $id"));
//                    if ($condition[0] == 1) {
//                        echo "<p>nie mozesz wyswietlic danych dla osoby z uprawnieniami</p>";
//                        exit();
//                    }
                    $sql2 = "select * from konta where userid='$id';";
                    $result2 = mysqli_fetch_all(mysqli_query($conn, $sql2), MYSQLI_ASSOC);
                    foreach ($result2 as $row) {
                        echo "<p>userid: ".$row['userid']."</p>";
                        echo "<p>username: ".$row['username']."</p>";
                        echo "<p>password hash:".$row['password']."</p>";
                        echo "<p>uprawnienia admin:".$row['sudo']."</p>";
                        echo "<p>url avatara:".$row['avatar_url']."</p>";
                    }
                }
            ?>
        </section>
    </main>
</body>
</html>
