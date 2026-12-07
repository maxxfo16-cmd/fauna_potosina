<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Modelo: Administrador (Autenticación Segura y Gestión de Cuenta)
 * ====================================================================
 */

require_once ROOT_PATH . '/core/Model.php';

class Administrador extends Model
{
    /**
     * Busca un administrador activo por su nombre de usuario
     */
    public function getPorUsuario(string $usuario): array|false
    {
        $sql = "SELECT 
                    id,
                    usuario,
                    password_hash,
                    nombre,
                    email,
                    activo,
                    ultimo_acceso
                FROM administradores
                WHERE usuario = :usuario
                  AND activo = 1
                LIMIT 1";

        return $this->fetchOne($sql, ['usuario' => $usuario]);
    }

    /**
     * Obtiene los datos del administrador por su ID
     */
    public function getPorId(int $id): array|false
    {
        $sql = "SELECT 
                    id,
                    usuario,
                    password_hash,
                    nombre,
                    email,
                    activo,
                    ultimo_acceso,
                    creado_en,
                    actualizado_en
                FROM administradores
                WHERE id = :id
                LIMIT 1";

        return $this->fetchOne($sql, ['id' => $id]);
    }

    /**
     * Registra la fecha y hora del último inicio de sesión exitoso
     */
    public function registrarAcceso(int $id): void
    {
        $sql = "UPDATE administradores
                SET ultimo_acceso = NOW()
                WHERE id = :id";

        $this->query($sql, ['id' => $id]);
    }

    /**
     * Actualiza la contraseña almacenando únicamente su hash Bcrypt
     */
    public function cambiarPassword(int $id, string $nuevoHash): bool
    {
        $sql = "UPDATE administradores
                SET password_hash = :hash
                WHERE id = :id";

        $stmt = $this->query($sql, [
            'hash' => $nuevoHash,
            'id'   => $id
        ]);

        return $stmt->rowCount() >= 0;
    }

    /**
     * Actualiza el nombre visible y correo de contacto del administrador
     */
    public function actualizarPerfil(int $id, string $nombre, ?string $email): bool
    {
        return $this->update(
            'administradores',
            [
                'nombre' => $nombre,
                'email'  => $email
            ],
            'id = :id',
            ['id' => $id]
        ) >= 0;
    }
}
