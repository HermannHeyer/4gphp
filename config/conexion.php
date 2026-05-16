<?php

class Conexion
{
    public static function conectar()
    {
        $host = "127.0.0.1";
        $puerto = "8889";
        $base_datos = "php4g";
        $usuario = "root";
        $password = "root";

        try {
            $conexion = new PDO(
                "mysql:host=$host;port=$puerto;dbname=$base_datos;charset=utf8",
                $usuario,
                $password
            );

            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conexion;

        } catch (PDOException $error) {
            die("Error de conexión: " . $error->getMessage());
        }
    }
}