<?php
function calculator(float $a, string $op, float $b) {
    switch($op) {
        case "+":
            return $a + $b;
        case "-":
            return $a - $b;
        case "*":
            return $a * $b;
        case "/":
            return ($b == 0) ? "Error: Pembagian dengan nol tidak di perbolehkan." : $a / $b;
        case "%":
            return ($b == 0) ? "Error: Modulus dengan nol tidak di perbolehkan." : $a % $b;
        case "^":
            return pow($a, $b);
        default:
            return "Operator tidak valid";


    }
}

echo calculator(5, "+", 5);

echo ("\n") . calculator(10, "/", 20);

echo ("\n") . calculator(10, "x", 20);
?>