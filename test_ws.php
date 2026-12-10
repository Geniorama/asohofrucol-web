<?php
// Función para convertir archivos en base64
function preparar_anexos($files) {
    $documentos = [];
    foreach ($files['tmp_name'] as $index => $tmpName) {
        if ($files['error'][$index] === UPLOAD_ERR_OK) {
            $documentos[] = [
                'nombre' => $files['name'][$index],
                'contenido' => base64_encode(file_get_contents($tmpName))
            ];
        }
    }
    return $documentos;
}

// Función para probar el Web Service
function test_web_service() {
    $url = 'https://sgdea.asohofrucol.com.co/api/pqr_ws';
    $headers = [
        'Authorization: Bearer base64:pEi2o9Q7D6Li1ElSH6BpC1Cxl5blJ2LpY0EKlAK43TQ=',
        'Content-Type: application/json'
    ];

    // Datos completos del formulario (ejemplo)
    $payload = [
        'anonima' => '10', // Ejemplo: 10 = Sí
        'tipo_identificacion' => '10', // Ejemplo: 10 = Cédula
        'numero_identificacion' => '1234567890',
        'nombre' => 'Prueba Usuario',
        'email' => 'prueba@ejemplo.com',
        'direccion' => 'Calle 123',
        'telefono' => '3001234567',
        'pais' => '170', // Ejemplo: 170 = Colombia
        'departamento' => '05', // Ejemplo: Código de Antioquia
        'edad' => '3', // Ejemplo: 3 = 18-40 años
        'estrato' => '2', // Ejemplo: 2 = Estrato 2
        'grupo_etnico' => '200', // Ejemplo: 200 = Indígena
        'escolaridad' => '4', // Ejemplo: 4 = Universitario
        'discapacidad' => '30', // Ejemplo: 30 = Visual
        'ocupacion' => '100', // Ejemplo: 100 = Estudiante
        'sexo' => 'M', // Ejemplo: M = Masculino
        'tipo_pqrs' => '1', // Ejemplo: 1 = Petición
        'detalle' => 'Este es un detalle completo para probar el WS.',
        'autoriza_respuesta' => '1', // Ejemplo: 1 = Autoriza
        'descripcion_anexos' => 'Estos son documentos de prueba.',
        'anexos' => [] // Se completará más adelante
    ];

    // Si hay archivos adjuntos en la prueba, convertirlos
    if (isset($_FILES['anexos'])) {
        $payload['anexos'] = preparar_anexos($_FILES['anexos']);
    }

    // Inicializar cURL
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Ignorar certificados SSL para pruebas

    // Ejecutar la solicitud
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    curl_close($ch);

    // Verificar la respuesta
    if ($httpCode === 200) {
        $result = json_decode($response, true);
        return [
            'success' => true,
            'message' => 'Conexión exitosa al WS.',
            'data_enviada' => $payload,
            'response' => $result
        ];
    } elseif ($error) {
        return [
            'success' => false,
            'message' => 'Error de conexión: ' . $error,
            'data_enviada' => $payload
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Error inesperado. Código HTTP: ' . $httpCode,
            'data_enviada' => $payload,
            'response' => $response
        ];
    }
}

// Manejo del test
header('Content-Type: application/json');

// Ejecutar el test y devolver el resultado
echo json_encode(test_web_service(), JSON_PRETTY_PRINT);
?>
