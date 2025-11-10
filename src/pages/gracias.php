<?php
session_start();

$name    = $_SESSION['contact_name'] ?? 'Amigo';
$email   = $_SESSION['contact_email'] ?? '';
$message = $_SESSION['contact_message'] ?? '';

unset($_SESSION['contact_name'], $_SESSION['contact_email'], $_SESSION['contact_message']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gracias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
          crossorigin="anonymous">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="container py-5">
    <h1 class="mb-4">¡Gracias por tu mensaje, <?php echo $name; ?>!</h1>
    <p>Te responderemos pronto al correo: <strong><?php echo $email; ?></strong></p>
    <p>Tu mensaje:</p>
    <blockquote class="border p-3"><?php echo $message; ?></blockquote>
    
</body>
</html>
