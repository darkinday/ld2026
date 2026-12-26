<?php
$polaczenie = mysqli_connect("localhost", "root", "", "szkola");
session_start();

if (isset($_SESSION['userid'])) {
    session_destroy();
}
Header("Location:zadanie_php_wyswietl_tabele.php");