<?php
// includes/db.php - Conexão com o banco de dados

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'menosemais');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="text-align:center;padding:50px;font-family:sans-serif;">
        <h2>Erro de ligação à base de dados</h2>
        <p>Verifique se o XAMPP está iniciado e o banco de dados foi importado.</p>
        <p><small>' . $conn->connect_error . '</small></p>
    </div>');
}

$conn->set_charset("utf8mb4");
?>