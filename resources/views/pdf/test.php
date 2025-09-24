<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PDF de prueba con Bootstrap</title>

    {{-- Bootstrap directamente embebido --}}
    <style>
      {!! file_get_contents(public_path('bootstrap/css/bootstrap.min.css')) !!}
    </style>

    {{-- Tus estilos personalizados si quieres --}}
    <style>
        body {
            font-family: 'Source Sans Pro', sans-serif;
            padding: 2rem;
        }
        .custom-box {
            border: 2px solid #555;
            padding: 1rem;
            border-radius: 8px;
            background-color: #f8f9fa;
        }
        .d-flex{
          display: flex!important;
          direction: row !important;
        }
    </style>
</head>
<body>
  <div style="display: flex; gap: 10px;">
      <div style="border: 1px solid #000; padding: 1rem;">Item 1</div>
      <div style="border: 1px solid #000; padding: 1rem;">Item 2</div>
      <div style="border: 1px solid #000; padding: 1rem;">Item 3</div>
  </div>

  <div style="width: 100%; overflow: hidden;">
    <div style="float: left; width: 28%; border: 1px solid black; padding: 10px; margin-right: 2%;">Item 1</div>
    <div style="float: left; width: 28%; border: 1px solid black; padding: 10px; margin-right: 2%;">Item 2</div>
    <div style="float: left; width: 28%; border: 1px solid black; padding: 10px;">Item 3</div>
    <div style="float: left; width: 28%; border: 1px solid black; padding: 10px; margin-right: 2%;">Item 1</div>
    <div style="float: left; width: 28%; border: 1px solid black; padding: 10px; margin-right: 2%;">Item 2</div>
    <div style="float: left; width: 28%; border: 1px solid black; padding: 10px;">Item 3</div>
</div>






  <div class="d-flex">
    <div class="p-2 bg-light border">Item 1</div>
    <div class="p-2 bg-light border">Item 2</div>
    <div class="p-2 bg-light border">Item 3</div>
  </div>

    <div class="container mt-5">
      <h1 class="text-primary">Texto con Bootstrap</h1>
      <button class="btn btn-danger">Botón con clase .btn-danger</button>
    </div>


    <div class="container">
        <h1 class="text-primary">¡Bootstrap está funcionando en PDF!</h1>
        <p class="lead">Este es un texto con la clase <code>.lead</code> de Bootstrap.</p>

        <div class="custom-box mt-4">
            <h4 class="text-success">Caja personalizada</h4>
            <button class="btn btn-danger">Botón de prueba</button>
        </div>
    </div>
    

</body>
</html>
