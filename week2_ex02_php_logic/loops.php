<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Loops</title>
</head>
<body>
    <h1>Exercise 02: Loops</h1>

    <h2>1. For Loop (0 to 10)</h2>
    <?php
        for ($i = 0; $i <= 10; $i++) {
            echo "<p>i is equal to $i</p>";
        }
    ?>

    <h2>2. Foreach Loop (South African Cities)</h2>
    <?php
        $cities = ["Cape Town", "Johannesburg", "Durban", "Pretoria", "Gqeberha"];

        foreach ($cities as $city) {
            echo "<p>$city</p>";
        }
    ?>

    <h2>3. While Loop (Countdown 10 to 0)</h2>
    <?php
        $countdown = 10;

        while ($countdown >= 0) {
            echo "<p>Countdown is equal to: $countdown</p>";
            $countdown--;
        }
    ?>

    <h2>4. Do-While Loop Demonstration</h2>
    <?php
        $counter = 6;

        // Observation comment:
        // A do-while loop executes the code block at least once BEFORE checking the condition.
        // Even though 6 is not <= 5, the code inside runs once and prints "6".

        do {
            echo "<p>Do-While counter is: $counter</p>";
            $counter++;
        } while ($counter <= 5);
    ?>
</body>
</html>