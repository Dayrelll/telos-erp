<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pedidos importados</title>
</head>
<body>
    <h2>Importação concluída</h2>

    <p>
        {{ $count }} pedidos foram importados com sucesso.
    </p>

    <p>
        Data: {{ now()->format('d/m/Y H:i') }}
    </p>
</body>
</html>
