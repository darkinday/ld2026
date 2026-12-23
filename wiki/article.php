<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>strona glowna</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>wiki template</h1>
    </header>
    <nav>
        <a href="main.php">main page</a> <br>
        <a href="create.php">write an article</a>
    </nav>
    <section>
        <?php 
        $conn = mysqli_connect("localhost", "root", "", "wiki");
        $id = $_GET['id'];
        $sql = "SELECT name, content, img, birthday FROM post WHERE id=$id";
        $result = mysqli_fetch_row(mysqli_query($conn, $sql));

        echo "<h2> $result[0] </h2> <hr>";
        echo "<p> $result[1] </p>";
        ?>
    </section>
    
    <aside>
        <?php 
            echo "<img src='img/" . $result[2] . "'> <hr>";
            echo "<p> brithday: " . $result[3] . "</p>";
            mysqli_close($conn);
        ?>

    </aside>

</body>
</html>