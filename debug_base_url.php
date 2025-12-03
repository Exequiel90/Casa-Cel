<?php
require_once 'includes/config.php';
echo "<h1>Debug BASE_URL</h1>";
echo "BASE_URL: " . BASE_URL . "<br>";
echo "SCRIPT_NAME: " . $_SERVER['SCRIPT_NAME'] . "<br>";
echo "REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "<br>";

echo "<h3>Enlaces de prueba:</h3>";
echo "<a href='" . BASE_URL . "/admin/usuarios.php'>Admin Usuarios</a><br>";
echo "<a href='" . BASE_URL . "/logout.php'>Logout</a><br>";
echo "<a href='" . BASE_URL . "/index.php'>Index</a><br>";
