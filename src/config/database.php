<?php

class Database {

    public static function conexao() : mysqli{
        $ini = parse_ini_file(dirname(__FILE__, 2) . '/env.ini', true);

        if($ini == false) {
            die("Arquivo não encontrado");
        }
 
        $conn = new mysqli($ini['host'], $ini['username'], $ini['password'], $ini['database']);

        if($conn->connect_error) {
            die("Erro: " . $conn->connect_error);
        }

        return $conn;
    }
}