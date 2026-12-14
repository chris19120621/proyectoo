<?php
// XAMPP local: ajusta estos datos si tu MySQL tiene otra configuración.
return [
 'dsn' => 'mysql:host=127.0.0.1;dbname=raices;charset=utf8mb4',
 'user' => 'root', 'password' => '',
 // Genera un hash con: php -r "echo password_hash('TU_CLAVE', PASSWORD_DEFAULT);"
 // Pega el hash aquí. Sin hash, la moderación queda bloqueada.
 'admin_hash' => '',
];
