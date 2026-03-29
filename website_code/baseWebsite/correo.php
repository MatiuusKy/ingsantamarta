<?php
/**
 * correo.php — Manejador del formulario de contacto
 * Ingeniería & Asociados Santa Marta
 */

// ====== CONFIGURACIÓN ======
define('DESTINATARIO',  'postventa@ingsantamarta.cl');
define('ASUNTO_PREFIX', '[Contacto Web] ');
define('REMITENTE',     'noreply@ingsantamarta.cl');
define('NOMBRE_SITIO',  'Ingeniería Santa Marta');
define('URL_EXITO',     'index.html?mensaje=enviado');
define('URL_ERROR',     'index.html?mensaje=error');

// ====== CABECERAS ======
header('Content-Type: text/html; charset=UTF-8');

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

// ====== SANITIZACIÓN ======
function limpiar(string $valor): string {
    return htmlspecialchars(strip_tags(trim($valor)), ENT_QUOTES, 'UTF-8');
}

$nombre   = limpiar($_POST['nombre']   ?? '');
$email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$telefono = limpiar($_POST['telefono'] ?? 'No indicado');
$servicio = limpiar($_POST['servicio'] ?? 'No especificado');
$mensaje  = limpiar($_POST['mensaje']  ?? '');

// ====== VALIDACIÓN ======
$errores = [];

if (strlen($nombre) < 2) {
    $errores[] = 'El nombre es requerido (mínimo 2 caracteres).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = 'El correo electrónico no es válido.';
}
if (strlen($mensaje) < 10) {
    $errores[] = 'El mensaje es muy corto (mínimo 10 caracteres).';
}

// Protección anti-spam: verificar que el email no sea conocido como spam
$dominios_bloqueados = ['mailinator.com', 'guerrillamail.com', 'tempmail.com', 'throwam.com'];
$dominio_email = strtolower(substr(strrchr($email, "@"), 1));
if (in_array($dominio_email, $dominios_bloqueados)) {
    $errores[] = 'Dominio de correo no permitido.';
}

if (!empty($errores)) {
    // Redirigir con error
    header('Location: ' . URL_ERROR . '&detalle=' . urlencode(implode(' | ', $errores)));
    exit;
}

// ====== CONSTRUCCIÓN DEL EMAIL ======
$asunto = ASUNTO_PREFIX . 'Nueva consulta de ' . $nombre . ' — ' . $servicio;

$cuerpo_texto = "
NUEVA SOLICITUD DE CONTACTO — " . NOMBRE_SITIO . "
========================================

DATOS DEL CLIENTE
-----------------
Nombre   : {$nombre}
Email    : {$email}
Teléfono : {$telefono}

SERVICIO CONSULTADO
-------------------
{$servicio}

MENSAJE
-------
{$mensaje}

========================================
Enviado desde el formulario web: https://ingsantamarta.cl
Fecha: " . date('d/m/Y H:i:s') . " (hora servidor)
";

// Email HTML
$cuerpo_html = '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nueva consulta web — ' . NOMBRE_SITIO . '</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:32px 0;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.08);">

          <!-- Header -->
          <tr>
            <td style="background:#070d1e;padding:32px 40px;text-align:left;">
              <p style="color:#f5a623;font-size:11px;font-weight:700;letter-spacing:3px;text-transform:uppercase;margin:0 0 8px;">Nueva consulta web</p>
              <h1 style="color:#ffffff;font-size:22px;font-weight:800;margin:0;">' . NOMBRE_SITIO . '</h1>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:36px 40px;">

              <p style="color:#666;font-size:14px;margin:0 0 28px;">
                Se ha recibido una nueva solicitud de contacto desde el sitio web. Datos del cliente:
              </p>

              <!-- Datos del cliente -->
              <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8f9fb;border-radius:6px;padding:20px;margin-bottom:24px;">
                <tr>
                  <td style="padding:6px 0;">
                    <strong style="color:#333;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Nombre</strong><br>
                    <span style="color:#111;font-size:16px;">' . $nombre . '</span>
                  </td>
                </tr>
                <tr>
                  <td style="padding:6px 0;border-top:1px solid #eee;">
                    <strong style="color:#333;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Email</strong><br>
                    <a href="mailto:' . $email . '" style="color:#1a6fe8;font-size:16px;">' . $email . '</a>
                  </td>
                </tr>
                <tr>
                  <td style="padding:6px 0;border-top:1px solid #eee;">
                    <strong style="color:#333;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Teléfono</strong><br>
                    <span style="color:#111;font-size:16px;">' . $telefono . '</span>
                  </td>
                </tr>
              </table>

              <!-- Servicio -->
              <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
                <tr>
                  <td style="background:#f5a623;border-radius:4px;padding:12px 20px;">
                    <strong style="color:#000;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Servicio consultado</strong><br>
                    <span style="color:#000;font-size:17px;font-weight:700;">' . $servicio . '</span>
                  </td>
                </tr>
              </table>

              <!-- Mensaje -->
              <strong style="color:#333;font-size:12px;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:10px;">Mensaje</strong>
              <div style="background:#f0f4f8;border-left:3px solid #1a6fe8;border-radius:0 6px 6px 0;padding:16px 20px;color:#333;font-size:15px;line-height:1.7;">
                ' . nl2br($mensaje) . '
              </div>

            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#f8f9fb;padding:20px 40px;border-top:1px solid #eee;">
              <p style="color:#999;font-size:12px;margin:0;">
                Enviado el ' . date('d/m/Y') . ' a las ' . date('H:i') . ' hrs desde ingsantamarta.cl<br>
                Para responder, escribe directamente a <a href="mailto:' . $email . '" style="color:#1a6fe8;">' . $email . '</a>
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>';

// ====== CABECERAS DEL EMAIL ======
$boundary = md5(uniqid(time()));
$cabeceras  = "From: " . NOMBRE_SITIO . " <" . REMITENTE . ">\r\n";
$cabeceras .= "Reply-To: {$nombre} <{$email}>\r\n";
$cabeceras .= "MIME-Version: 1.0\r\n";
$cabeceras .= "Content-Type: multipart/alternative; boundary=\"{$boundary}\"\r\n";
$cabeceras .= "X-Mailer: PHP/" . phpversion() . "\r\n";

$cuerpo_completo  = "--{$boundary}\r\n";
$cuerpo_completo .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
$cuerpo_completo .= $cuerpo_texto . "\r\n";
$cuerpo_completo .= "--{$boundary}\r\n";
$cuerpo_completo .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
$cuerpo_completo .= $cuerpo_html . "\r\n";
$cuerpo_completo .= "--{$boundary}--";

// ====== ENVÍO ======
$enviado = mail(DESTINATARIO, $asunto, $cuerpo_completo, $cabeceras);

// ====== RESPUESTA AL CLIENTE (auto-reply) ======
if ($enviado) {
    $asunto_reply  = 'Recibimos tu solicitud — ' . NOMBRE_SITIO;
    $cuerpo_reply  = "Hola {$nombre},\n\nHemos recibido tu solicitud sobre \"{$servicio}\".\n";
    $cuerpo_reply .= "Un ejecutivo técnico se pondrá en contacto contigo en menos de 24 horas hábiles.\n\n";
    $cuerpo_reply .= "— Equipo " . NOMBRE_SITIO . "\n";
    $cuerpo_reply .= "Tel: (+56) 9 5375 2933\n";
    $cuerpo_reply .= "Email: " . DESTINATARIO . "\n";

    $cab_reply  = "From: " . NOMBRE_SITIO . " <" . REMITENTE . ">\r\n";
    $cab_reply .= "Content-Type: text/plain; charset=UTF-8\r\n";

    mail($email, $asunto_reply, $cuerpo_reply, $cab_reply);

    header('Location: ' . URL_EXITO);
} else {
    header('Location: ' . URL_ERROR);
}
exit;
