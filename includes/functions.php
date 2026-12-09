<?php
require_once __DIR__.'/../config/database.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($v): string { return CURRENCY.' '.number_format((float)$v, 2); }
function redirect(string $url): never { header('Location: '.$url); exit; }
function logged_in(): bool { return !empty($_SESSION['user']); }
function require_login(): void { if (!logged_in()) redirect('index.php?page=login'); }
function is_admin(): bool { return logged_in() && ($_SESSION['user']['role'] ?? '') === 'admin'; }
function require_admin(): void { require_login(); if (!is_admin()) { http_response_code(403); exit('No tienes permiso para acceder a esta sección.'); } }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Sesión expirada. Recarga la página e inténtalo otra vez.'); } }
function flash(string $type, string $message): void { $_SESSION['flash'] = compact('type','message'); }
function audit(string $action, string $details=''): void { if (!logged_in()) return; $s=db()->prepare('INSERT INTO audit_logs(user_id,action,details,ip_address) VALUES(?,?,?,?)'); $s->execute([$_SESSION['user']['id'],$action,$details,$_SERVER['REMOTE_ADDR'] ?? '']); }
function upload_product_image(array $file): ?string {
 if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
 if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('No se pudo subir la imagen.');
 if ($file['size'] > 4*1024*1024) throw new RuntimeException('La imagen supera 4 MB.');
 $info = @getimagesize($file['tmp_name']); if (!$info) throw new RuntimeException('El archivo no es una imagen válida.');
 $mime = $info['mime']; $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime] ?? null;
 if (!$ext) throw new RuntimeException('Formato permitido: JPG, PNG o WEBP.');
 $dir=__DIR__.'/../uploads/products'; if (!is_dir($dir)) mkdir($dir,0775,true);
 $name=bin2hex(random_bytes(16)).'.'.$ext;
 if (!move_uploaded_file($file['tmp_name'],$dir.'/'.$name)) throw new RuntimeException('No se pudo guardar la imagen.');
 return 'uploads/products/'.$name;
}
function page_title(string $page): string { $titles=['dashboard'=>'Panel de control','products'=>'Productos','categories'=>'Categorías','customers'=>'Clientes','inventory'=>'Inventario','sales'=>'Ventas','reports'=>'Reportes','users'=>'Usuarios','audit'=>'Auditoría','invoice'=>'Factura']; return $titles[$page] ?? 'SIGIV Pro'; }
