<?php

function sumar($a, $b) {
    if (!is_numeric($a) || !is_numeric($b)) {
        throw new Exception("Los parámetros deben ser números");
    }
    return $a + $b;
}

try {
    echo "Resultado: " . sumar(5, 7) . "<br>";
    echo "Resultado: " . sumar(5, "hola") . "<br>"; 
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
