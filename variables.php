<?php
// --- 1. Formatted Bio Paragraph ---
$name = "Unako";
$age = 22;
$fav_colour = "Blue";
$fav_hobby = "Coding";

echo "<h2>Developer Bio</h2>";
echo "<p>Hi, my name is <strong>$name</strong>. I am <strong>$age</strong> years old. My favourite colour is <strong>$fav_colour</strong> and I enjoy <strong>$fav_hobby</strong> in my free time.</p>";

echo "<hr>";

// --- 2. BMI Calculator ---
$height = 1.75; // in meters
$weight = 70;   // in kilograms

$bmi = $weight / ($height * $height);
$bmi_formatted = number_format($bmi, 2);

$category = "";
if ($bmi < 18.5) {
    $category = "Underweight";
} elseif ($bmi >= 18.5 && $bmi < 24.9) {
    $category = "Normal weight";
} elseif ($bmi >= 25 && $bmi < 29.9) {
    $category = "Overweight";
} else {
    $category = "Obese";
}

echo "<h2>BMI Calculator</h2>";
echo "<p>Height: {$height}m | Weight: {$weight}kg</p>";
echo "<p>Your BMI is <strong>$bmi_formatted</strong>, which falls into the category: <strong>$category</strong>.</p>";

echo "<hr>";

// --- 3. Float to Integer Conversion using intval() ---
$float_val = 87.65;
$int_val = intval($float_val);

echo "<h2>Type Conversion</h2>";
echo "<p>Original Float value: $float_val</p>";
echo "<p>Converted Integer value: $int_val</p>";

echo "<hr>";

// --- 4. Identify Data Types using gettype() ---
$var_int = 100;
$var_float = 19.99;
$var_string = "Hello PHP";
$var_array = array("HTML", "CSS", "JS", "PHP");

echo "<h2>Data Type Inspection</h2>";
echo "<ul>";
echo "<li>Variable <code>\$var_int</code> ($var_int) is of type: <strong>" . gettype($var_int) . "</strong></li>";
echo "<li>Variable <code>\$var_float</code> ($var_float) is of type: <strong>" . gettype($var_float) . "</strong></li>";
echo "<li>Variable <code>\$var_string</code> (\"$var_string\") is of type: <strong>" . gettype($var_string) . "</strong></li>";
echo "<li>Variable <code>\$var_array</code> is of type: <strong>" . gettype($var_array) . "</strong></li>";
echo "</ul>";
?>