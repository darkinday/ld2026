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
            <form action="" method="post">
                <label for="name">persons name</label><br>
                <input type="text" maxlength='50' name="name" id="name" required> <br>
                <label for="aside_content">content of the right side panel</label> <br>
                <textarea name="aside_content" id="aside_content" maxlength="70" rows="5" cols="20" required>type here ...</textarea> <br>
                <label for="content">main content of the article</label> <br>
                <textarea name="content" id="content" maxlength="10000" rows="8" cols="90" required>type here ...</textarea> <br>
                <label for="img">photo</label> <br>
                <input type="file" name="img" id="img" required> <hr>

                <input type="submit" value="post this article" class="important"> 
            </form>
            <?php 
            $conn = mysqli_connect("localhost", "root", "", "wiki");
            if (!empty($_POST["content"])) {
                $name = $_POST['name'];
                $aside_content = $_POST['aside_content'];
                $content = $_POST['content'];
                $img = $_POST['img'];
                $sql = "INSERT INTO post(name, aside_content, content, img) VALUES('$name', '$aside_content', '$content', '$img')";
                mysqli_query($conn, $sql);
            }
            ?>
        </section>

        <aside>
            <h4>formatting help</h4>
            <p>aside content:</p>
            <p>separate each information with a semicolon (;)</p>
            <p>hyperlink:</p>
            <p>use html &lt;a&gt; tag syntax</p>
            <p>example:</p>
            <p>&lt;a href="folder/file"&gt; hyperlinked text &lt;/a&gt;</p>
        </aside>
    </div>
</body>
</html>