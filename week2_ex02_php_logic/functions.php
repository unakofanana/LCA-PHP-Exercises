<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Functions</title>
</head>
<body>
    <h1>Exercise 02: Functions</h1>

    <h2>1. printGreeting Function</h2>
    <?php
        function printGreeting($name) {
            echo "<p>Hello, $name! Welcome back.</p>";
        }

        printGreeting("Unako");
    ?>

    <h2>2. multiply Function</h2>
    <?php
        function multiply($a, $b) {
            return $a * $b;
        }

        $result = multiply(7, 8);
        echo "<p>7 multiplied by 8 is: <strong>$result</strong></p>";
    ?>

    <h2>3. arrayLooper Function</h2>
    <?php
        function arrayLooper($array) {
            foreach ($array as $item) {
                echo "<p>$item</p>";
            }
        }

        $fruits = ["Apple", "Banana", "Mango", "Orange", "Grape"];
        arrayLooper($fruits);
    ?>

    <h2>4. calculateDiscount Function</h2>
    <?php
        function calculateDiscount($amount) {
            if ($amount > 1000) {
                $discount_rate = 0.10;
            } elseif ($amount >= 500 && $amount <= 999) {
                $discount_rate = 0.05;
            } elseif ($amount >= 250 && $amount <= 499) {
                $discount_rate = 0.02;
            } else {
                $discount_rate = 0.00;
            }

            $discount_amount = $amount * $discount_rate;
            $final_amount = $amount - $discount_amount;

            return [
                'original' => $amount,
                'rate' => $discount_rate * 100,
                'final' => $final_amount
            ];
        }

        $purchase = calculateDiscount(1200);
        echo "<p>Original Amount: R{$purchase['original']}</p>";
        echo "<p>Discount Applied: {$purchase['rate']}%</p>";
        echo "<p><strong>Final Amount: R{$purchase['final']}</strong></p>";
    ?>
</body>
</html>