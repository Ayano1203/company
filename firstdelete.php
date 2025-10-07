<?php



$conn = new PDO('mysql:host=localhost;dbname=company','phpstorm','p@ssw0rt');
$sql = 'DELETE FROM employees WHERE id =:id';
$id = $_GET['id'];
$stmt = $conn ->prepare ($sql);
$stmt->bindValue(':id', $id);
$stmt->execute();

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

</body>
</html>
