<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $marks=34;
    switch(true)
    {
        case($marks>80 && $marks<=100):
            echo "Grade A";
            break;
        case($marks>70 && $marks<=80):
            echo "Grade B";
            break;
        case($marks>60 && $marks<=70):
            echo "Grade C";
            break;
        case($marks>50 && $marks<=60):
            echo "Grade D";
            break;
        case($marks>20 && $marks<=50):
            echo "Grade E";
            break;
        case($marks>0 && $marks<=20):
            echo "Grade F repeat the Unit";
            break;
            default:
        echo "Invalid Marks bro!";         
    }
     ?>
</body>
</html>