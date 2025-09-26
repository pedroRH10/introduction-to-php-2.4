<?php
class MiExcepcion extends Exception {
    public function __toString() {
        return "Ocurrió un error: " . $this->getMessage();
    }
}

function dividir($a, $b) {
    if (!is_numeric($a) || !is_numeric($b)) {
        throw new MiExcepcion("Los parámetros deben ser números");
    }
    if ($b == 0) {
        throw new MiExcepcion("No se puede dividir entre cero");
    }
    return $a / $b;
}

try {
    echo "Resultado: " . dividir(10, 2) . "<br>";
    echo "Resultado: " . dividir(8, 0) . "<br>";  
    echo "Resultado: " . dividir(5, "hola") . "<br>"; 
} catch (MiExcepcion $e) {
    echo $e; 
}
?>
