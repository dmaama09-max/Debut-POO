<?php
require_once dirname(__DIR__) . "/Config/database.php";



class Classe
{
    public ?int $id;
    public string $nom;



    public function __construct(?int $id = null, string $nom = "")
    {
        $this->id = $id;
        $this->nom = $nom;
    }



    public function __toString(): string
    {
        return $this->nom;
    }



    public static function depuisTableau(array $donnees): Classe
    {
        return new Classe(
            (int) $donnees['id'],
            $donnees['nom']
        );
    }



    public static function getAll(): array
    {
        $sql = "SELECT * FROM classe ORDER BY nom";
        $lignes = Database::query($sql, false);

        $classes = [];
        foreach ($lignes as $ligne) {
            $classes[] = self::depuisTableau($ligne);
        }

        return $classes;
    }


    
    public static function getById(int $id): ?Classe
    {
        $sql = "SELECT * FROM classe WHERE id = :id";
        $ligne = Database::executeQuery($sql, ['id' => $id]);

        return $ligne ? self::depuisTableau($ligne) : null;
    }
}
