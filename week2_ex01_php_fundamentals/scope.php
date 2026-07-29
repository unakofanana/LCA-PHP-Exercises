<?php
echo "<h2>PHP Variable Scope Demonstration</h2>";

// --- 1. Global Scope ---
$global_var = "I am a GLOBAL variable";

function testGlobal() {
    global $global_var; // Accessing global variable inside function
    echo "<p>Inside function using global keyword: <strong>$global_var</strong></p>";
}

testGlobal();

echo "<hr>";

// --- 2. Local Scope ---
function testLocal() {
    $local_var = "I am a LOCAL variable";
    echo "<p>Inside function: <strong>$local_var</strong></p>";
}

testLocal();

// Demonstrating local variable is not accessible outside
echo "<p>Attempting to access \$local_var outside function: ";
if (isset($local_var)) {
    echo $local_var;
} else {
    echo "<em>Variable is not accessible outside the function (Local Scope).</em>";
}
echo "</p>";

echo "<hr>";

// --- 3. Static Scope ---
function testStatic() {
    static $counter = 1;
    echo "<p>Function call count: <strong>$counter</strong></p>";
    $counter++;
}

echo "<h3>Static Variable Call Loop:</h3>";
testStatic(); // Call 1
testStatic(); // Call 2
testStatic(); // Call 3
?>