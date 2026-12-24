<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>strona glowna</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="container">
        <header>
            <h1>wiki template</h1>
        </header>
        <nav>
            <a href="main.php">main page</a><br>
            <a href="create.php">write an article</a>
        </nav>
        <section>
            <h2>articles</h2>
            <?php 
            $conn = mysqli_connect("localhost", "root", "", "wiki");
            $sql = "SELECT id,name FROM post";
            $result = mysqli_fetch_all(mysqli_query($conn, $sql));
            foreach ($result as $row) {
                echo "<a href='article.php?id=" . $row[0] . "'>" . $row[1] . "</a> <br>";
            }
            ?>

        </section>
    </div>
</body>
</html>