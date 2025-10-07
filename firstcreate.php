
<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    ?>

    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Daten einlesen</title>
    </head>
    <body>

    <form method="post" action="">

        <input type="text" name="fname" placeholder="fname">
        <input type="text" name="lname" placeholder="lname">
        <input type="submit" value="Absenden">


        <a href="ersteseite.php"><h3>back</h3></a>
    </body>
    </html>

    <?php


}elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = $_POST['fname'];;
    $lname = $_POST['lname'];
    $conn = new PDO('mysql:host=localhost;dbname=company','phpstorm','p@ssw0rt');
    $sql = "INSERT INTO employees (fname, lname) VALUES (:fname, :lname)";
    $stmt = $conn ->prepare($sql);
    $stmt->bindParam(':fname', $fname);
    $stmt->bindParam(':lname', $lname);
    $stmt->execute();
    echo 'Hier soll es in die DB';

}

?>