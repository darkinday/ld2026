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
            <a href="main.php">main page</a> <br>
            <a href="create.php">write an article</a> <br>
            <?php $id = $_GET['id']; echo "<a href=edit.php?id=".  $id . " class='important'>edit this article</a><br>"; ?>
        </nav>
        <section>
            <?php 
            $conn = mysqli_connect("localhost", "root", "", "wiki");
            
            $sql = "SELECT name, content, img, aside_content FROM post WHERE id=$id";
            $result = mysqli_fetch_row(mysqli_query($conn, $sql));

            echo "<h2> $result[0] </h2>";
            echo "<p> $result[1] </p>";
            ?>
        </section>
        
        <aside>
            <?php 
                echo "<img src='img/" . $result[2] . "'> <hr>";
                $aside_content = explode(";",$result[3]);
                foreach ($aside_content as $row) {
                    echo "<p> $row <p>";
                }
                mysqli_close($conn);
            ?>

        </aside>
    </div>
</body>
</html>