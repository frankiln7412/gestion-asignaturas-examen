<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Listado de Asignaturas</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align:left; }
  </style>
</head>
<body>
  <h1>Asignaturas</h1>

  <table>
    <thead>
      <tr><th>ID</th><th>Nombre</th><th>Nivel</th><th>Creado</th></tr>
    </thead>
    <tbody>
      @foreach($asignaturas as $a)
      <tr>
        <td>{{ $a->id }}</td>
        <td>{{ $a->nombre }}</td>
        <td>{{ $a->nivel }}</td>
        <td>{{ $a->created_at }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
