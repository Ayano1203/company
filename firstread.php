<?php




$conn = new PDO('mysql:host=localhost;dbname=company','phpstorm','p@ssw0rt');
$sql = 'SELECT * FROM employees';
$stmt= $conn -> prepare($sql);
$stmt -> execute();
$array = $stmt-> fetchAll(PDO::FETCH_ASSOC); //modeがなければデータが混ざってしまう。Valueが多重して反映される


function createTable(array $data, array|false $ueberschriften=false, string $farbe_1='lightblue', string $farbe_2='lightcoral')
{
    // start table
    echo "<table>";

    // header
    if ($ueberschriften !== false) {
        echo "<tr>";
        foreach ($ueberschriften as $header) {
            echo "<th>$header</th>";
        }
        echo "</tr>";
    }

    // data
    $i = 0;  // count the rows
    foreach ($data as $row) {


        // change the background color of the rows
        if ($i % 2 == 0) {
            $color = $farbe_1;  // even number = blue
        } else {
            $color = $farbe_2;  // odd number = red
        }

        echo "<tr style='background-color: $color;'>";

        // output the data
        foreach ($row as $cell) {
            echo "<td>$cell</td>";

        }

        echo "</tr>";
        $i++;  // add the row number
    }

    // finish table
    echo "</table>";
}


createTable($array, ['ID','Vorname','Nachname','<input type="submit" value="delete">']);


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
<a href="ersteseite.php"><h3>back</h3></a>
</body>
</html>





