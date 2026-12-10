<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario PQR</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Formulario PQR</h2>

        <?php
        // Mostrar mensajes enviados por el servidor de WS
        if (isset($_GET['message'])): ?>
            <div class="alert alert-<?php echo $_GET['type'] === 'success' ? 'success' : 'danger'; ?> text-center">
                <?php echo htmlspecialchars($_GET['message']); ?>
            </div>
        <?php endif; ?>

        <form id="pqrs-form" method="POST" action="https://servidor-ws.com/process_form.php" enctype="multipart/form-data">
            <!-- Campos del formulario -->
            <div class="mb-3">
                <label for="numero01" class="form-label">Número</label>
                <input type="text" id="numero01" name="numero01" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="texto01" class="form-label">Texto</label>
                <textarea id="texto01" name="texto01" class="form-control" rows="4" required></textarea>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Enviar</button>
            </div>
        </form>
    </div>
</body>
</html>
