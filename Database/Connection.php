<?php

    namespace Database;

    use PDO;
    use PDOException;

    class Connection {
        
        private static ?PDO $db = null;

        private function __construct() {}
    
        public static function getConnection(): PDO {
            if(self::$db === null) {
                try {
                    // Credenciais do Banco
                    $host = 'localhost';
                    $dbname = 'simple_project';
                    $user = 'root';
                    $password = '';

                    self::$db = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
                    self::$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    
                    return self::$db;
                } catch (PDOException $e) {
                    die("Erro na conexão com o banco de dados: " . $e->getMessage());
                }
            } else {
                return self::$db;
            } 
        }
    }