<?php
    $id = $_GET['id']; 
    $conn = mysqli_connect("localhost", "root", "", "wiki");
    $sql = "SELECT name, content, img, aside_content FROM post WHERE id=$id";
    $result = mysqli_fetch_row(mysqli_query($conn, $sql));
    $result_content = explode(";", $result[1]);
?>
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
            <?php 
            echo "<a href=edit.php?id=".  $id . " class='important'>edit this article</a><hr>";
            for ($i=0; $i < count($result_content); $i++) { 
                if ($i % 2 == 1) {

                    echo "<a href='#" . trim(str_replace(" ", "", $result_content[$i])) . "'>$result_content[$i]</a>";
                }                
            }
            ?>
        </nav>
        <section>
            <?php 
            echo "<h2> $result[0] </h2><hr>";
            for ($i=0; $i < count($result_content); $i++) { 
                if ($i % 2 == 0) {
                    echo "<p> $result_content[$i] </p>";
                } else {
                    echo "<h3 id='" . trim(str_replace(" ", "", $result_content[$i])) . "'> $result_content[$i] </h2>";
                }
            }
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