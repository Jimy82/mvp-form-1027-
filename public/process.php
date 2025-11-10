<?php
session_start();

// Depuración segura: no rompe headers
error_log("Process.php iniciado");

$db_host = "mysql";
$db_user = "root";
$db_pass = "rootpass";
$db_name = "mvp_db";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $errors = [];

    // Validaciones
    if (empty($name)) {
        $errors[] = "El nombre es obligatorio.";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "El email no tiene un formato válido.";
    } else {
        $domain = substr(strrchr($email, "@"), 1);
        if (!checkdnsrr($domain, "MX") && !checkdnsrr($domain, "A")) {
            $errors[] = "El dominio del email no existe.";
        }
    }

    if (empty($message)) {
        $errors[] = "El mensaje no puede estar vacío.";
    }

    // Si hay errores, guardarlos y redirigir
    if (!empty($errors)) {
        $_SESSION['contact_errors'] = $errors;
        $_SESSION['contact_data']   = ['name' => $name, 'email' => $email, 'message' => $message];
        header('Location: index.php?route=contacto');
        exit;
    }

    // Sanitización para la sesión
    $_SESSION['contact_name']    = htmlspecialchars($name);
    $_SESSION['contact_email']   = htmlspecialchars($email);
    $_SESSION['contact_message'] = htmlspecialchars($message);

    // Conexión a la base de datos
    $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
    if (!$conn) {
        error_log("Conexión fallida: " . mysqli_connect_error());
        $_SESSION['contact_errors'] = ["Error al conectar con la base de datos."];
        header('Location: index.php?route=contacto');
        exit;
    }

    // Verificar si el email ya existe
    $check_stmt = mysqli_prepare($conn, "SELECT id FROM contacts WHERE email = ?");
    if (!$check_stmt) {
        error_log("Error al preparar la consulta: " . mysqli_error($conn));
        $_SESSION['contact_errors'] = ["Error interno de la base de datos."];
        mysqli_close($conn);
        header('Location: index.php?route=contacto');
        exit;
    }

    mysqli_stmt_bind_param($check_stmt, "s", $email);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_bind_result($check_stmt, $existing_id);

    if (mysqli_stmt_fetch($check_stmt)) {
        $_SESSION['contact_errors'] = ["El email ya está registrado."];
        $_SESSION['contact_data']   = ['name' => $name, 'email' => $email, 'message' => $message];
        mysqli_stmt_close($check_stmt);
        mysqli_close($conn);
        header('Location: index.php?route=contacto');
        exit;
    }

    mysqli_stmt_close($check_stmt);

    // Insertar el mensaje en la base de datos
    $stmt = mysqli_prepare($conn, "INSERT INTO contacts (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
    if (!$stmt) {
        error_log("Error en la preparación de la consulta: " . mysqli_error($conn));
        $_SESSION['contact_errors'] = ["Error interno de la base de datos."];
        mysqli_close($conn);
        header('Location: index.php?route=contacto');
        exit;
    }

    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['contact_success'] = "¡Tu mensaje se ha enviado correctamente!";
    } else {
        $_SESSION['contact_errors'] = ["Error al guardar en la base de datos: " . mysqli_stmt_error($stmt)];
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header('Location: index.php?route=contacto');
    exit;

} else {
    // Si no es POST, redirige
    header('Location: index.php?route=contacto');
    exit;
}
