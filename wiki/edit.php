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
            <?php 
                $conn = mysqli_connect("localhost", "root", "", "wiki");
                $id = $_GET['id'];
                $sql = "SELECT name, content, aside_content, img FROM post WHERE id=$id";
                $result = mysqli_fetch_row(mysqli_query($conn, $sql));

            ?>
            <form action="" method="post">
                <label for="name">persons name</label><br>
                <input type="text" maxlength='50' name="name" id="name" required value="<?php echo $result[0];?>"> <br>
                <label for="aside_content">content of the right side panel</label> <br>
                <textarea name="aside_content" id="aside_content" maxlength="200" rows="5" cols="20" required ><?php echo $result[2];?></textarea> <br>
                <label for="content">main content of the article</label> <br>
                <textarea name="content" id="content" maxlength="500" rows="10" cols="90" required ><?php echo $result[1];?></textarea> <br>
                <label for="img">photo</label> <br>
                <input type="file" name="img" id="img"> <hr>

                <input type="submit" value="submit the changes" class="important"> 
            </form>
            <?php 
            if (!empty($_POST["content"])) {
                $name = $_POST['name'];
                $aside_content = $_POST['aside_content'];
                $content = $_POST['content'];
                if (empty($_POST['img'])){
                    $sql = "UPDATE post SET name='$name', aside_content='$aside_content', content='$content' WHERE id=$id";
                } else {
                    $img = $_POST['img'];
                    $sql = "UPDATE post SET name='$name', aside_content='$aside_content', content='$content', img='$img' WHERE id=$id";
                }

                mysqli_query($conn, $sql);
            }
            ?>
        </section>

        <aside>
            <h4>image present on the page</h4>
            <img src="img/<?php echo $result[3];?>" alt=""> <hr>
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