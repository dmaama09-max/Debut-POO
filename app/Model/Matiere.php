<?php
require_once dirname(__DIR__) . "/Config/database.php";



class Matiere
{
    public ?int $id;
    public string $libelle;

    public function __construct(?int $id = null, string $libelle = "")
    {
        $this->id = $id;
        $this->libelle = $libelle;
    }

    public function __toString(): string
    {
        return $this->libelle;
    }

    public static function depuisTableau(array $donnees): Matiere
    {
        return new Matiere(
            (int) $donnees['id'],
            $donnees['libelle']
        );
    }

    public static function getAll(): array
    {
        $sql = "SELECT * FROM matiere ORDER BY libelle";
        $lignes = Database::query($sql, false);

        $matieres = [];
        foreach ($lignes as $ligne) {
            $matieres[] = self::depuisTableau($ligne);
        }

        return $matieres;
    }

    public static function getById(int $id): ?Matiere
    {
        $sql = "SELECT * FROM matiere WHERE id = :id";
        $ligne = Database::executeQuery($sql, ['id' => $id]);

        return $ligne ? self::depuisTableau($ligne) : null;
    }
}
