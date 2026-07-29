<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Intro</title>
</head>
<body>

    <!-- Embed PHP to output H1 greeting -->
    <h1><?php echo "Welcome to PHP Programming!"; ?></h1>

    <?php
    // 1. Output Name, Favourite Language, and Reason
    echo "<p><strong>Name:</strong> Unako Fanana</p>";
    echo "<p><strong>Favourite Language:</strong> JavaScript because of its versatility across full-stack development.</p>";

    // 2. Calculate and print sum of two numbers
    $num1 = 15;
    $num2 = 25;
    $sum = $num1 + $num2;
    echo "<p>The sum of $num1 and $num2 is: <strong>$sum</strong></p>";

    // 3. Display Today's Date
    echo "<p>Today is " . date("l, F j, Y") . "</p>";

    // 4. Random Lucky Number
    $lucky_number = rand(1, 100);
    echo "<p>Your lucky number today is: <strong>$lucky_number</strong></p>";
    ?>

</body>
</html>