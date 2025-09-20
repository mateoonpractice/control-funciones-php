<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>PHP - Control y Funciones</title>
</head>
<body>
     <!-- Header con estilo Bootstrap -->
     <header class="bg-primary text-white py-5 mb-5">
          <div class="container text-center">
               <h1 class="display-4 mb-3">Actividad 2</h1>
               <h2 class="h4 mb-3">Ejercicios de Lógica con Estructuras de Control y Funciones en PHP</h2>
               <p class="lead">Desarrollado por <strong>Mateo Lopez</strong></p>
          </div>
     </header>

     <!-- Contenido principal -->
     <main class="container">
          <!-- Ejercicio Fibonacci -->
          <section class="row justify-content-center mb-5">
               <div class="col-lg-8">
                    <div class="card shadow">
                         <div class="card-body">
                              <?php include 'fibo.php'; ?>
                         </div>
                    </div>
               </div>
          </section>

          <!-- Ejercicio Palíndromo -->
          <section class="row justify-content-center mb-5">
               <div class="col-lg-8">
                    <div class="card shadow">
                         <div class="card-body">
                              <?php include 'palindromo.php'; ?>
                         </div>
                    </div>
               </div>
          </section>

          <!-- Ejercicio Números Primos -->
          <section class="row justify-content-center mb-5">
               <div class="col-lg-8">
                    <div class="card shadow">
                         <div class="card-body">
                              <?php include 'primo.php'; ?>
                         </div>
                    </div>
               </div>
          </section>
     </main>

</body>
</html>