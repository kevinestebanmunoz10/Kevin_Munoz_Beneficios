<?php
// Conexión a la base de datos con PDO

class database
{
    // Datos de conexión
    private $host = 'localhost';
    private $dbname = 'Kevin_Munoz_Beneficios';
    private $user = 'root';
    private $pass = '';
    private $charset = 'utf8mb4';

    // Retorna la conexión PDO
    public function conectar()
    {
        try {
            // DSN de la conexión
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";

            // Opciones de PDO
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            return new PDO($dsn, $this->user, $this->pass, $opciones);
        } catch (PDOException $e) {
            // Error de conexión
            die('Error en la conexión a MySQL: ' . $e->getMessage());
        }
    }
}
