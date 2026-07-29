<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Conditionals</title>
</head>
<body>
    <h1>Exercise 02: Conditionals</h1>

    <h2>1. Budget Calculator</h2>
    <?php
        $total_budget = 5000;
        $groceries = 1500;
        $transport = 800;
        $entertainment = 500;

        $total_expenses = $groceries + $transport + $entertainment;
        $remaining_balance = $total_budget - $total_expenses;

        echo "<p>Total Budget: R$total_budget</p>";
        echo "<p>Total Expenses: R$total_expenses</p>";
        echo "<p><strong>Remaining Balance: R$remaining_balance</strong></p>";
    ?>

    <h2>2. Age Category Checker</h2>
    <?php
        $age = 22;

        if ($age < 12) {
            $category = "Child";
        } elseif ($age >= 13 && $age <= 17) {
            $category = "Teen";
        } elseif ($age >= 18 && $age <= 64) {
            $category = "Adult";
        } else {
            $category = "Senior";
        }

        echo "<p>Age: $age - Category: <strong>$category</strong></p>";
    ?>

    <h2>3. Simple Interest Calculator</h2>
    <?php
        $principal = 10000;
        $rate = 0.05;
        $time = 3;

        $interest = $principal * $rate * $time;
        $total_amount = $principal + $interest;

        echo "<p>Principal: R$principal</p>";
        echo "<p>Interest (5% for 3 years): R$interest</p>";
        echo "<p><strong>Total Amount: R$total_amount</strong></p>";
    ?>

    <h2>4. Voter Eligibility Check</h2>
    <?php
        $voter_age = 24;
        $is_registered = true;

        if ($voter_age >= 18 && $voter_age <= 35 && $is_registered) {
            echo "<p>Status: <strong>Eligible to vote in youth category!</strong></p>";
        } else {
            echo "<p>Status: <strong>Not eligible to vote in youth category.</strong></p>";
        }
    ?>
</body>
</html>