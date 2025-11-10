<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sombrero Seleccionador de Hogwarts</title>
    <!-- Bootstrap CSS para estilos bonitos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Estilos personalizados para darle un toque mágico */
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Georgia', serif;
        }
        
        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            max-width: 600px;
        }
        
        h1 {
            color: #2c3e50;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .form-label {
            font-weight: bold;
            color: #34495e;
        }
        
        .btn-magic {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 40px;
            font-size: 1.1em;
            font-weight: bold;
            transition: transform 0.3s ease;
        }
        
        .btn-magic:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        .intro-text {
            color: #555;
            font-size: 1.1em;
            margin-bottom: 30px;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Título principal -->
        <h1 class="text-center mb-4">🎓 Bienvenido a Hogwarts 🎓</h1>
        
        <!-- Texto introductorio -->
        <p class="intro-text text-center">
            El Sombrero Seleccionador decidirá a qué casa perteneces. 
            Introduce tu nombre y descubre tu destino mágico...
        </p>
        
        <!-- FORMULARIO -->
        <!-- 
            Explicación del formulario:
            - action="bienvenida.php" → Cuando se envíe el formulario, los datos irán a bienvenida.php
            - method="POST" → Los datos se envían de forma "oculta" (no aparecen en la URL)
            - Esto es importante para que bienvenida.php pueda recibir el nombre y apellidos
        -->
        <form action="bienvenida.php" method="POST">
            
            <!-- Campo para el NOMBRE -->
            <div class="mb-3">
                <!-- 
                    La etiqueta <label> describe qué debe introducir el usuario
                    El atributo "for" conecta la etiqueta con el input mediante el "id"
                -->
                <label for="nombre" class="form-label">Nombre:</label>
                
                <!-- 
                    Input para que el usuario escriba su nombre
                    - type="text" → Campo de texto normal
                    - name="nombre" → Nombre de la variable que recibirá PHP ($_POST['nombre'])
                    - id="nombre" → Identificador único del elemento
                    - required → El campo es obligatorio (no se puede enviar vacío)
                    - placeholder → Texto de ejemplo que aparece cuando el campo está vacío
                -->
                <input 
                    type="text" 
                    class="form-control" 
                    id="nombre" 
                    name="nombre" 
                    placeholder="Ej: Harry" 
                    required
                >
            </div>
            
            <!-- Campo para los APELLIDOS -->
            <div class="mb-3">
                <label for="apellidos" class="form-label">Apellidos:</label>
                
                <!-- 
                    Input para los apellidos
                    - name="apellidos" → Variable que recibirá PHP ($_POST['apellidos'])
                    - El resto funciona igual que el campo de nombre
                -->
                <input 
                    type="text" 
                    class="form-control" 
                    id="apellidos" 
                    name="apellidos" 
                    placeholder="Ej: Potter" 
                    required
                >
            </div>
            
            <!-- Botón para enviar el formulario -->
            <div class="text-center mt-4">
                <!-- 
                    Botón de tipo "submit" → Al hacer clic, envía el formulario
                    Los datos de nombre y apellidos se enviarán a bienvenida.php
                -->
                <button type="submit" class="btn btn-primary btn-magic">
                    🎩 Descubrir mi Casa
                </button>
            </div>
            
        </form>
        
        <!-- Nota informativa -->
        <p class="text-center text-muted mt-4" style="font-size: 0.9em;">
            💫 El Sombrero Seleccionador nunca se equivoca...
        </p>
    </div>
</body>
</html>