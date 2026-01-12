<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $day=6;
    
    switch ($day)
    {
        case 1:
            echo "Monday";
            break;
        case 2:
            echo "Tuesday";
            break;
        case 3:
            echo "Wednesday";
            break;
        case 4:
            echo "Thursday";
            break;
        case 5:
            echo "friday";
            break;
        case 6:
            echo "saturday";
            break;
        case 7:
            echo "Sunday";
            break;
         default:
         echo "Invalid day!";                           
    }
     ?>
</body>
</html>