<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>associative array</title>
</head>
<body>
    <?php
    $Student = array(
        "Name"=> "Naiyem",
        "Age"=> "20",
        "Roll"=> "623309",
        "Grade"=> "A",
    );

        echo "Student Name: " . $Student ["Name"] . "<br>"; 
        echo "Student Age: " . $Student ["Age"] . "<br>";
        echo "Student Roll: " . $Student ["Roll"] . "<br>";
        echo "Student Grade: " . $Student ["Grade"] . "<br>";

    ?>
</body>
</html>