<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes">
    <title>Gestión de Libros</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet">
    
    <style type="text/css">
        body { background-color: #f5f5f5; }
        .table { border-top: 2px solid #ccc; background-color: #fff; }
        .container-fluid { margin-top: 50px; }
        .panel { box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <div class="container-fluid">
        @yield('content')
    </div>

    <!-- Scripts: JQuery debe ir antes que Bootstrap -->
    <script src="ajax.googleapis.com"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    
</body>
</html>
