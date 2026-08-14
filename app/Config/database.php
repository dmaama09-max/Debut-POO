<?php

class Database
{
    /** @var PDO|null Unique instance de connexion, partagée par tout le script */
    private static ?PDO $pdo = null;
    private function __construct()
    {
    }



    public static function getConnexion(): PDO
    {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO(
                    "pgsql:host=localhost;dbname=studentnotemanagement;port=5432",
                    "postgres",
                    "Mams14101"
                );
                self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (Exception $ex) {
                die('Erreur : ' . $ex->getMessage());
            }
        }

        return self::$pdo;
    }




    public static function query(string $sql, bool $single = true): array
    {
        $statement = self::getConnexion()->query($sql);
        $result = $single ? $statement->fetch() : $statement->fetchAll();
        return $result !== false ? $result : [];
    }


    public static function executeQuery(string $sql, array $datas, bool $single = true): array
    {
        $statement = self::prepare($sql, $datas);
        $result = $single ? $statement->fetch() : $statement->fetchAll();
        return $result !== false ? $result : [];
    }
    public static function executeUpdate(string $sql, array $datas): int
    {
        $statement = self::prepare($sql, $datas);

        if (str_starts_with(strtoupper(trim($sql)), 'INSERT')) {
            return (int) self::getConnexion()->lastInsertId();
        }

        return $statement->rowCount();
    }

    private static function prepare(string $sql, array $datas): PDOStatement
    {
        $statement = self::getConnexion()->prepare($sql);
        $statement->execute($datas);
        return $statement;
    }
}
