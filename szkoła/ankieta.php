<!DOCTYPE html><br>
<html lang="en"><br>
<head><br>
    <meta charset="UTF-8"><br>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"><br>
    <title><br>Document</title><br>
    <link rel="stylesheet" href="1.css">
</head><br>
<body><br>
    <form method="POST"><br>
        <label for="przedmiot"><br>ulubiony przemiot (lista wyboru)</label><br>
        <select name="przedmiot" id="przedmiot"><br>
            <option value="informatyka"><br>informtyka</option><br>
            <option value="matemtyka"><br>matematyka</option><br>
            <option value="chemia"><br>chemia KOCHAM CCHEMIE KOCHAM CHEMIE</option><br>
        </select><br>
        <label for="nauczyciel"><br>nauczyciel</label><br>
        <input type="text" name="nauczyciel" id="nauczyciel"><br>
        <label for="czas"><br>ILE SIE UCYZSZ w  doMU</label><br>
        <input type="number" name="czas" id="czas"><br>
        <label for="data"><br>KIEDY przyszedles Do szk0ly</label><br>
        <input type="date" name="data" id="data"><br>
        <label for="opinia"><br>czy lubisz tom szkole</label><br>
        <input type="checkbox" name="opinia" id="opinia"> <p>zeskroluj aby wsyalc ankiete</p> <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
        <input type="submit" value="WSTAWWYSLIJ ANKIETE">

    </form><br>
    <?php
    if (isset($_POST["przedmiot"])) {
        $Ulubiony_przedmiot = $_POST['przedmiot'];
        $Ulubiony_nauczyciel = $_POST['nauczyciel'];
        $Godziny_w_domu = $_POST['czas'];
        $Data_przyjscia = $_POST['data'];
        if (isset($_POST['opinia'])) {
            $Lubi_szkole = 1;    
        } else
            $Lubi_szkole = 0;
        $sql = "INSERT INTO ankieta (Ulubiony_przedmiot, Ulubiony_nauczyciel, Godziny_w_domu, Data_przyjscia, Lubi_szkole) VALUES ('$Ulubiony_przedmiot', '$Ulubiony_nauczyciel', '$Godziny_w_domu', '$Data_przyjscia', '$Lubi_szkole');";
        mysqli_query(mysqli_connect("localhost", "root", "", "szkola"), $sql);
    }
    ?>
</body><br>
</html><br>