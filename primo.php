<?php
// Función que determina si un número es primo
function esPrimo($numero) {
    if ($numero <= 1) return false;

    for ($i = 2; $i <= sqrt($numero); $i++) {
        if ($numero % $i == 0) return false;
    }

    return true;
}

// Lógica del formulario y resultado
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["numero_primo"])) {
    $numero = intval($_POST["numero_primo"]);

    if ($numero > 0) {
        if (esPrimo($numero)) {
            $resultado = "El número $numero es primo.";
        } else {
            $resultado = "El número $numero no es primo.";
        }
    } else {
        $resultado = "Por favor ingresa un número mayor a 0.";
    }
}
?>

<!-- HTML del componente Números Primos -->
<div class="text-center">
    <h2 class="h4 text-warning mb-4">
        <i class="fas fa-calculator"></i> Comprobar si un número es primo
    </h2>
    <form method="post" class="mb-4">
        <div class="form-group">
            <label for="numero_primo" class="font-weight-bold">Ingresa un número:</label>
            <div class="input-group justify-content-center">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-warning text-dark">
                        <i class="fas fa-hashtag"></i>
                    </span>
                </div>
                <input type="number" name="numero_primo" id="numero_primo" class="form-control text-center" style="max-width: 200px;" required>
            </div>
        </div>
        <button type="submit" class="btn btn-warning btn-lg px-4 text-dark">
            <i class="fas fa-search"></i> Calcular
        </button>
    </form>

    <?php if(!empty($resultado)): ?>
    <div class="result-section mt-4">
        <h3 class="h5 text-muted mb-3">Resultado:</h3>
        <div class="alert alert-warning border-warning">
            <p class="mb-0 font-weight-bold text-dark"><?php echo $resultado; ?></p>
        </div>
    </div>
    <?php endif; ?>
</div>
