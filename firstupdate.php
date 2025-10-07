<?php
if($_SERVER["REQUEST_METHOD"] == "GET"){
    $id = $_GET['id'];
    $conn = new PDO('mysql:host=localhost;dbname=company','phpstorm','p@ssw0rt');
    $sql = 'Select FROM employees WHERE id =:id';
    $stmt = $conn ->prepare ($sql);
    $stmt->bindValue(':id', $id);
    $stmt->execute();
    $result = $stmt ->fetchAll(PDO::FETCH_ASSOC);
    $fname = $result['fname'];
    $lname = $result['lname'];

    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>First Update</title>
    </head>
    <body>

    <form method="post" action="">

        <input type="text" name="fname" placeholder="fname" value="<?= $fname ?>">
        <input type="text" name="lname" placeholder="lname" value="<?= $lname ?>">
        <input type="text" name = "id" placeholder="id" value="<?= $id ?>">
        <input type="submit" value="Absenden">
    </form>
    <?php

}elseif($_SERVER["REQUEST_METHOD"] === "POST"){
    $fname = $_POST['fname'];;
    $lname = $_POST['lname'];
    $id = $_POST['id'];
    $conn = new PDO('mysql:host=localhost;dbname=company','phpstorm','p@ssw0rt');
    $sql = 'UPDATE employees set fname = :fname, lname=:lname WHERE id =:id';
    $stmt = $conn ->prepare($sql);
    $stmt -> bindparam(':fname', $fname);
    $stmt-> bindParam(':lname', $lname);
    $stmt-> bindParam(':id', $id);
    $stmt -> execute;
}
    ?>
        <a href="ersteseite.php"><h3>back</h3></a>
    </body>
    </html>
