<?php
class UserManager
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Crear usuario (para admin)
    public function crearUsuario($datos)
    {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO usuarios (email, password, id_rol, id_cliente, activo) 
                VALUES (?, ?, ?, ?, ?)
            ");

            $password_hash = password_hash($datos['password'], PASSWORD_DEFAULT);
            return $stmt->execute([
                $datos['email'],
                $password_hash,
                $datos['id_rol'],
                $datos['id_cliente'] ?? null,
                $datos['activo'] ?? 1
            ]);
        } catch (PDOException $e) {
            error_log("Error crear usuario: " . $e->getMessage());
            return false;
        }
    }

    // Obtener todos los usuarios (para admin)
    public function obtenerUsuarios()
    {
        try {
            $stmt = $this->db->prepare("
                SELECT u.*, r.nombre as rol_nombre, 
                       CONCAT(c.nombre, ' ', c.apellido) as cliente_nombre 
                FROM usuarios u 
                LEFT JOIN roles r ON u.id_rol = r.id_rol 
                LEFT JOIN clientes c ON u.id_cliente = c.id_cliente 
                ORDER BY u.fecha_creacion DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error obtener usuarios: " . $e->getMessage());
            return [];
        }
    }

    // Registrar nuevo cliente con usuario automáticamente
    public function registrarCliente($datos_cliente, $email, $password)
    {
        try {
            $this->db->beginTransaction();

            // Verificar si el DNI ya existe
            $stmt_check = $this->db->prepare("SELECT id_cliente FROM clientes WHERE dni = ?");
            $stmt_check->execute([$datos_cliente['dni']]);

            if ($stmt_check->fetch()) {
                throw new Exception("El DNI ya está registrado");
            }

            // Insertar cliente
            $stmt_cliente = $this->db->prepare("
                INSERT INTO clientes (nombre, apellido, dni, contacto) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt_cliente->execute([
                $datos_cliente['nombre'],
                $datos_cliente['apellido'],
                $datos_cliente['dni'],
                $email // Usamos el email como contacto
            ]);

            $id_cliente = $this->db->lastInsertId();

            // Crear usuario para el cliente
            $usuario_creado = $this->crearUsuario([
                'email' => $email,
                'password' => $password,
                'id_rol' => 3, // Rol cliente
                'id_cliente' => $id_cliente
            ]);

            if (!$usuario_creado) {
                throw new Exception("Error al crear usuario");
            }

            $this->db->commit();
            return $id_cliente;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Error registrar cliente: " . $e->getMessage());
            return false;
        }
    }

    // Actualizar usuario
    public function actualizarUsuario($id_usuario, $datos)
    {
        try {
            $sql = "UPDATE usuarios SET email = ?, id_rol = ?, activo = ?";
            $params = [$datos['email'], $datos['id_rol'], $datos['activo']];

            // Si se proporciona nueva contraseña
            if (!empty($datos['password'])) {
                $sql .= ", password = ?";
                $params[] = password_hash($datos['password'], PASSWORD_DEFAULT);
            }

            $sql .= " WHERE id_usuario = ?";
            $params[] = $id_usuario;

            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Error actualizar usuario: " . $e->getMessage());
            return false;
        }
    }

    // Obtener usuario por ID
    public function obtenerUsuario($id_usuario)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                INNER JOIN roles r ON u.id_rol = r.id_rol 
                WHERE u.id_usuario = ?
            ");
            $stmt->execute([$id_usuario]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error obtener usuario: " . $e->getMessage());
            return false;
        }
    }

    // Verificar si email existe
    public function emailExiste($email, $excluir_id = null)
    {
        try {
            $sql = "SELECT id_usuario FROM usuarios WHERE email = ?";
            $params = [$email];

            if ($excluir_id) {
                $sql .= " AND id_usuario != ?";
                $params[] = $excluir_id;
            }

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return (bool) $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error verificar email: " . $e->getMessage());
            return false;
        }
    }
}
