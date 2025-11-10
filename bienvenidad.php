<?php
/*
================================================================================
    SOMBRERO SELECCIONADOR DE HOGWARTS - bienvenida.php
================================================================================

    Este archivo recibe los datos del formulario (nombre y apellidos),
    selecciona una casa aleatoriamente y muestra un mensaje personalizado
    con los colores y estilos de la casa seleccionada.

*/

// PASO 1: RECIBIR LOS DATOS DEL FORMULARIO
// =========================================
/*
    Cuando el usuario envía el formulario desde index.php, los datos llegan aquí.
    Usamos $_POST['nombre'] y $_POST['apellidos'] para acceder a esos datos.
    
    La función htmlspecialchars() protege contra ataques XSS (seguridad básica).
    Convierte caracteres especiales en entidades HTML, por ejemplo:
    - < se convierte en &lt;
    - > se convierte en &gt;
    Esto evita que alguien pueda inyectar código malicioso.
*/
$nombre = htmlspecialchars($_POST['nombre']);
$apellidos = htmlspecialchars($_POST['apellidos']);


// PASO 2: ARRAY MULTIDIMENSIONAL CON LA INFORMACIÓN DE CADA CASA
// ================================================================
/*
    Un array multidimensional es como una "tabla" o "lista de listas".
    
    Estructura:
    $casas_info = [
        "NombreCasa" => [
            "propiedad1" => "valor1",
            "propiedad2" => "valor2"
        ]
    ]
    
    Acceder a los datos:
    $casas_info["Gryffindor"]["background_color"] → devuelve "#740001"
    
    Esto nos permite guardar toda la información de cada casa de forma organizada.
*/
$casas_info = [
    "Gryffindor" => [
        "background_color" => "#740001",        // Color de fondo (rojo oscuro)
        "text_color" => "#FFD700",              // Color del texto (dorado)
        "welcome_message" => "Coraje, valor y determinación. ¡Bienvenido a Gryffindor!",
        "message_background" => "#D3A625",      // Fondo del mensaje
        "image" => "https://images.ctfassets.net/usf1vwtuqyxm/2W1uHqTIysuWSIkq8CcCWG/3b3b6a1d704580b31d2ec3cc98d1fe80/Gryffindor_Crest_Transparent.png"
    ],
    "Hufflepuff" => [
        "background_color" => "#FFDB00",        // Amarillo brillante
        "text_color" => "#60605B",              // Gris oscuro
        "welcome_message" => "Lealtad, paciencia y trabajo duro. ¡Bienvenido a Hufflepuff!",
        "message_background" => "#EEE117",      // Amarillo claro
        "image" => "https://images.ctfassets.net/usf1vwtuqyxm/4TslqK56TkWuAEceGmMiQq/5f54ff67b66f77abf2e96e6c57ea2d80/Hufflepuff_Crest_Transparent.png"
    ],
    "Ravenclaw" => [
        "background_color" => "#0E1A40",        // Azul muy oscuro
        "text_color" => "#946B2D",              // Dorado/bronce
        "welcome_message" => "Inteligencia, creatividad y sabiduría. ¡Bienvenido a Ravenclaw!",
        "message_background" => "#5D5D5D",      // Gris medio
        "image" => "https://images.ctfassets.net/usf1vwtuqyxm/6MKWCSQxvqx1eRdWR2vWub/d59bc642e05f23f0ca75d96095dcfc6b/Ravenclaw_Crest_Transparent.png"
    ],
    "Slytherin" => [
        "background_color" => "#1A472A",        // Verde oscuro
        "text_color" => "#AAAAAA",              // Gris plateado
        "welcome_message" => "Ambición, astucia y liderazgo. ¡Bienvenido a Slytherin!",
        "message_background" => "#5D5D5D",      // Gris medio
        "image" => "https://images.ctfassets.net/usf1vwtuqyxm/5P2HCs8S91F6p7OgY54xum/0b7696a101b0907e0d60926a52da1060/Slytherin_Crest_Transparent.png"
    ]
];


// PASO 3: SELECCIÓN ALEATORIA DE LA CASA
// ========================================
/*
    Queremos elegir UNA casa al azar de entre las 4 disponibles.
    
    array_keys($casas_info) → Devuelve un array con las CLAVES (nombres de las casas)
    Resultado: ["Gryffindor", "Hufflepuff", "Ravenclaw", "Slytherin"]
    
    array_rand($casas) → Devuelve un ÍNDICE aleatorio del array
    Por ejemplo, podría devolver 2 (que corresponde a "Ravenclaw")
    
    $casas[índice] → Obtenemos el nombre de la casa en esa posición
*/
$casas = array_keys($casas_info);              // ["Gryffindor", "Hufflepuff", "Ravenclaw", "Slytherin"]
$indice_aleatorio = array_rand($casas);        // Por ejemplo: 2
$casa_seleccionada = $casas[$indice_aleatorio]; // Por ejemplo: "Ravenclaw"


// PASO 4: OBTENER LA INFORMACIÓN DE LA CASA SELECCIONADA
// ========================================================
/*
    Ahora que sabemos qué casa fue seleccionada, accedemos a su información
    del array multidimensional usando $casas_info[$casa_seleccionada]
    
    Guardamos cada propiedad en una variable para usarla más fácilmente en el HTML.
*/
$background_color = $casas_info[$casa_seleccionada]['background_color'];
$text_color = $casas_info[$casa_seleccionada]['text_color'];
$welcome_message = $casas_info[$casa_seleccionada]['welcome_message'];
$message_background = $casas_info[$casa_seleccionada]['message_background'];
$image = $casas_info[$casa_seleccionada]['image'];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a tu casa de Hogwarts</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* 
            ESTILOS DINÁMICOS CON PHP
            =========================
            Aquí usamos PHP dentro del CSS para aplicar los colores de la casa seleccionada.
            
            Sintaxis: <?php echo $variable; ?>
            Esto "imprime" el valor de la variable en el lugar donde está escrito.
        */
        body {
            /* El color de fondo cambia según la casa */
            background-color: <?php echo $background_color; ?>;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Georgia', serif;
        }
        
        .container {
            background: rgba(255, 255, 255, 0.98);
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.5);
            max-width: 800px;
            text-align: center;
        }
        
        h1 {
            /* El color del título cambia según la casa */
            color: <?php echo $text_color; ?>;
            font-size: 3em;
            font-weight: bold;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
            margin-bottom: 30px;
        }
        
        .welcome-message {
            /* El fondo del mensaje de bienvenida cambia según la casa */
            background-color: <?php echo $message_background; ?>;
            /* El color del texto cambia según la casa */
            color: <?php echo $text_color; ?>;
            padding: 30px;
            border-radius: 15px;
            margin-top: 20px;
            font-size: 1.3em;
            font-weight: bold;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        }
        
        .student-name {
            font-size: 1.5em;
            margin-top: 15px;
            color: #2c3e50;
            font-weight: bold;
        }
        
        .house-crest {
            max-width: 250px;
            margin: 30px auto;
            animation: fadeIn 1.5s ease-in;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .back-button {
            margin-top: 30px;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.3s ease;
        }
        
        .back-button:hover {
            transform: scale(1.05);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <!-- TÍTULO CON EL NOMBRE DE LA CASA -->
        <!--
            Usamos <?php echo $casa_seleccionada; ?> para mostrar el nombre de la casa.
            Por ejemplo, si salió "Gryffindor", mostrará: "¡Bienvenido a Gryffindor!"
        -->
        <h1>🎓 ¡Bienvenido a <?php echo $casa_seleccionada; ?>! 🎓</h1>
        
        <!-- ESCUDO DE LA CASA -->
        <!--
            Mostramos la imagen del escudo de la casa usando la URL guardada en $image.
            El alt es texto alternativo que aparece si la imagen no carga.
        -->
        <img src="<?php echo $image; ?>" alt="Escudo de <?php echo $casa_seleccionada; ?>" class="house-crest">
        
        <!-- MENSAJE DE BIENVENIDA PERSONALIZADO -->
        <!--
            Este div tiene la clase "welcome-message" que ya tiene los estilos dinámicos
            aplicados según la casa (color de fondo y texto).
        -->
        <div class="welcome-message">
            <!-- Mostramos el mensaje característico de la casa -->
            <p><?php echo $welcome_message; ?></p>
            
            <!-- NOMBRE Y APELLIDOS DEL ESTUDIANTE -->
            <!--
                Concatenamos (unimos) el nombre y apellidos para mostrar:
                "Harry Potter, eres oficialmente un miembro de Gryffindor"
            -->
            <p class="student-name">
                <?php echo $nombre . " " . $apellidos; ?>, eres oficialmente un miembro de <?php echo $casa_seleccionada; ?>.
            </p>
            
            <p style="margin-top: 20px; font-size: 0.9em;">
                💫 Tu aventura en Hogwarts comienza ahora...
            </p>
        </div>
        
        <!-- BOTÓN PARA VOLVER AL INICIO -->
        <a href="index.php" class="back-button">
            🔙 Seleccionar otra vez
        </a>
        
    </div>
</body>
</html>