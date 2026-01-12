<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <form method="post">
    Enter your age:
    <input type="number" name="age">
    <br><br>
    <input type="submit" name="submit" value="Check Voting">
</form>
  <?php
function checkVoting($age)
{
    if ($age >= 18) {
        echo "You are allowed to vote";
    } else {
        echo "You are NOT allowed to vote";
    }
}

if (isset($_POST['submit'])) {
    $age = $_POST['age'];
    checkVoting($age);
}
?>

</body>
</html>