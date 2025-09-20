<?php
// Función que genera los primeros n números de la serie Fibonacci
function generarFibonacci($n) {
    $fibonacci = [0, 1];

    if ($n == 1) return [0];
    if ($n == 2) return $fibonacci;

    for ($i = 2; $i < $n; $i++) {
        $fibonacci[$i] = $fibonacci[$i - 1] + $fibonacci[$i - 2];
    }

    return $fibonacci;
}

// Lógica del formulario y resultado
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["numero_fib"])) {
    $numero = intval($_POST["numero_fib"]);
    if ($numero > 0) {
        $serie = generarFibonacci($numero);
        $resultado = implode(", ", $serie);
    } else {
        $resultado = "Por favor ingresa un número mayor a 0.";
    }
}
?>

<!-- HTML del componente Fibonacci -->
<div class="text-center">
    <h2 class="h4 text-success mb-4">
        <i class="fas fa-calculator"></i> Generador de Serie Fibonacci
    </h2>
    <form method="post" class="mb-4">
        <div class="form-group">
            <label for="numero_fib" class="font-weight-bold">Ingresa un número:</label>
            <div class="input-group justify-content-center">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-success text-white">
                        <i class="fas fa-hashtag"></i>
                    </span>
                </div>
                <input type="number" name="numero_fib" id="numero_fib" class="form-control text-center" style="max-width: 200px;" required>
            </div>
        </div>
        <button type="submit" class="btn btn-success btn-lg px-4">
            <i class="fas fa-play"></i> Calcular
        </button>
    </form>

    <?php if(!empty($resultado)): ?>
    <div class="result-section mt-4">
        <h3 class="h5 text-muted mb-3">Resultado:</h3>
        <div class="alert alert-success border-success">
            <p class="mb-0 font-weight-bold"><?php echo $resultado; ?></p>
        </div>
    </div>
    <?php endif; ?>
</div>
