<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Datos del Proveedor</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="form-container">
        <div class="form-header">
            Datos del proveedor
        </div>
        
        <form class="form-body">
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre">
            </div>

            <div class="form-group">
                <label for="direccion">Dirección</label>
                <input type="text" id="direccion" name="direccion" placeholder="Direccion">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="tel-residencial">Teléfono residencial</label>
                    <input type="text" id="tel-residencial" name="tel-residencial" placeholder="Telefono">
                </div>
                <div class="form-group">
                    <label for="tel-celular">Celular</label>
                    <input type="text" id="tel-celular" name="tel-celular" placeholder="Telefono celular">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Correo electronico">
            </div>

            <button type="submit" class="btn-submit">Guardar</button>
        </form>
    </div>

</body>
</html>