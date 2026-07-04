<?php
session_start();

// Conexión simulada a la Base de Datos
$conexion = new mysqli("localhost", "usuario", "password", "mi_base_de_datos");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir RUT y limpiar puntos y guiones
    $rutSocio = $_POST['rut'];
    $rutLimpio = str_replace(array('.', '-'), '', $rutSocio);
    $rutLimpio = strtoupper($rutLimpio); // Forzar la 'K' mayúscula
    
    $passwordInput = $_POST['password'];

    // Consulta segura usando Prepared Statements para evitar Inyección SQL
    $stmt = $conexion->prepare("SELECT id, nombre, password_hash FROM usuarios WHERE rut = ?");
    $stmt->bind_param("s", $rutLimpio);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();
        
        // Verificar la contraseña usando encriptación segura (bcrypt)
        if (password_verify($passwordInput, $usuario['password_hash'])) {
            // Login exitoso, crear variables de sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            
            header("Location: Dashboard.php"); // Redirigir a zona privada
            exit();
        } else {
            echo "Contraseña incorrecta.";
        }
    } else {
        echo "El RUT no se encuentra registrado.";
    }
    $stmt->close();
}
$conexion->close();
?>
