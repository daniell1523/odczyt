<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Witam</h1>
    <?php
    $polaczenie = mysqli_connect("localhost", "root", "", "uczniowie");
    if (!$polaczenie) {
        die("błąd połączenia:");
    }
    $zapytanie ="SELECT * FROM uzytkownicy;";
    $wynik = mysqli_query($polaczenie, $zapytanie);
    echo "<ul>";
    while ($wiersz = mysqli_fetch_array($wynik))
    {
       echo "<li>".$wiersz[1]." ".$wiersz[2]."</li>";
    }
    echo "</ul>";
    mysqli_close($polaczenie);
    ?>
</body>
</html>