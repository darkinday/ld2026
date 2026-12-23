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
        <a href="main.php">main page</a><br>
        <a href="create.php">write an article</a>
    </nav>
    <section>
        <form action="" method="post">
            <label for="name">persons name</label><br>
            <input type="text" maxlength='50' name="name" id="name" required> <br>
            <label for="birthday">birthday</label> <br>
            <input type="date" name="birthday" id="birthday"required> <br>
            <label for="content">main content of the article</label> <br>
            <textarea name="content" id="content" maxlength="200" rows="5" cols="20" required>type here ...</textarea> <br>
            <label for="img">photo</label> <br>
            <input type="file" name="img" id="img" required> <hr>

            <input type="submit" value="post the article" style="border: 1px solid red;"> 
        </form>
        <?php 
        $conn = mysqli_connect("localhost", "root", "", "wiki");
        if (!empty($_POST["content"])) {
            $name = $_POST['name'];
            $birthday = $_POST['birthday'];
            $content = $_POST['content'];
            $img = $_POST['img'];
            $sql = "INSERT INTO post(name, birthday, content, img) VALUES('$name', '$birthday', '$content', '$img')";
            mysqli_query($conn, $sql);
        }
        ?>
    </section>
</body>
</html>