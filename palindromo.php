<?php
// Función que determina si una cadena es un palíndromo
function esPalindromo($texto) {
    $texto = strtolower($texto);
    $texto = preg_replace("/[^a-z0-9]/", "", $texto);
    return $texto === strrev($texto);
}

// Lógica del formulario y resultado
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["cadena"])) {
    $cadena = $_POST["cadena"];
    if (!empty($cadena)) {
        if (esPalindromo($cadena)) {
            $resultado = "\"$cadena\" es un palíndromo.";
        } else {
            $resultado = "\"$cadena\" no es un palíndromo.";
        }
    } else {
        $resultado = "Por favor ingresa una palabra o frase.";
    }
}
?>

<!-- HTML del componente Palíndromo -->
<div class="text-center">
    <h2 class="h4 text-info mb-4">
        <i class="fas fa-spell-check"></i> Comprobar si un texto es palíndromo
    </h2>
    <form method="post" class="mb-4">
        <div class="form-group">
            <label for="cadena" class="font-weight-bold">Ingresa una palabra o frase:</label>
            <div class="input-group justify-content-center">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-info text-white">
                        <i class="fas fa-font"></i>
                    </span>
                </div>
                <input type="text" name="cadena" id="cadena" class="form-control text-center" style="max-width: 300px;" required>
            </div>
        </div>
        <button type="submit" class="btn btn-info btn-lg px-4">
            <i class="fas fa-check-circle"></i> Comprobar
        </button>
    </form>

    <?php if(!empty($resultado)): ?>
    <div class="result-section mt-4">
        <h3 class="h5 text-muted mb-3">Resultado:</h3>
        <div class="alert alert-info border-info">
            <p class="mb-0 font-weight-bold"><?php echo $resultado; ?></p>
        </div>
    </div>
    <?php endif; ?>
</div>
