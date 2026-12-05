<?php
// Conexión a la base de datos con PDO

class database
{
    // Datos de conexión
    // Servidor MySQL donde se ejecuta la aplicación.
    private $host = 'localhost';
    // Esquema que contiene las tablas del sistema.
    private $dbname = 'Kevin_Munoz_Beneficios';
    // Usuario configurado para conectarse a MySQL.
    private $user = 'root';
    // Clave del usuario de base de datos.
    private $pass = '';
    // Codificación para almacenar correctamente caracteres Unicode.
    private $charset = 'utf8mb4';

    // Retorna la conexión PDO
    public function conectar()
    {
        try {
            // Construye el DSN con servidor, esquema y codificación.
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";

            // Activa excepciones, resultados asociativos y consultas preparadas nativas.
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
