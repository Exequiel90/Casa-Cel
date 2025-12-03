<?php
class Auth
{
    private $db;
    private $usuario_actual = null;

    public function __construct($db)
    {
        $this->db = $db;
        $this->iniciarSesion();
        $this->cargarUsuario();
    }

    private function iniciarSesion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function cargarUsuario()
    {
        if (isset($_SESSION['usuario'])) {
            $this->usuario_actual = $_SESSION['usuario'];
        }
    }

    public function login($email, $password)
    {
        $stmt = $this->db->prepare("
            SELECT u.*, r.nombre as rol, r.permisos 
            FROM usuarios u 
            INNER JOIN roles r ON u.id_rol = r.id_rol 
            WHERE u.email = ? AND u.activo = 1
        ");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['usuario'] = [
                'id' => $usuario['id_usuario'],
                'email' => $usuario['email'],
                'rol' => $usuario['rol'],
                'permisos' => json_decode($usuario['permisos'], true),
                'id_cliente' => $usuario['id_cliente']
            ];

            $this->actualizarUltimoLogin($usuario['id_usuario']);
            $this->cargarUsuario();

            return true;
        }
        return false;
    }

    public function logout()
    {
        unset($_SESSION['usuario']);
        session_destroy();
        $this->usuario_actual = null;
    }

    public function usuario()
    {
        return $this->usuario_actual;
    }

    public function check()
    {
        return $this->usuario() !== null;
    }

    public function tienePermiso($permiso)
    {
        $usuario = $this->usuario();
        return $usuario && in_array($permiso, $usuario['permisos']);
    }

    public function esAdmin()
    {
        return $this->usuario() && $this->usuario()['rol'] === 'admin';
    }

    public function esVendedor()
    {
        return $this->usuario() && $this->usuario()['rol'] === 'vendedor';
    }

    public function esCliente()
    {
        return $this->usuario() && $this->usuario()['rol'] === 'cliente';
    }

    private function actualizarUltimoLogin($id_usuario)
    {
        $stmt = $this->db->prepare("UPDATE usuarios SET ultimo_login = NOW() WHERE id_usuario = ?");
        $stmt->execute([$id_usuario]);
    }
}
