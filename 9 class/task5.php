<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>multi-dimensional array</title>
</head>
<body>
    <?php
    $Students = array(
        array(
            "Name"=> "Naiyem",
             "Age"=> 21
        ),
        array(
            "Name"=> "Nasir",
            "Age"=> 18
        ),
        array(
            "Name"=> "Balal",
            "Age"=> 22
        )
    );

    foreach ($Students as $Student) {
        if ($Student["Age"] > 20) {
            echo "Name: " . $Student["Name"] . "<br>";
            echo "Age: " . $Student["Age"] . "<br><br>";

        }
    }
    
    ?>    

</body>
</html>