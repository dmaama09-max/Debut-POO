<?php
require_once dirname(__DIR__) . "/Config/database.php";

class Periode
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

    public static function depuisTableau(array $donnees): Periode
    {
        return new Periode(
            (int) $donnees['id'],
            $donnees['libelle']
        );
    }

    public static function getAll(): array
    {
        $sql = "SELECT * FROM periode ORDER BY libelle";
        $lignes = Database::query($sql, false);

        $periodes = [];
        foreach ($lignes as $ligne) {
            $periodes[] = self::depuisTableau($ligne);
        }

        return $periodes;
    }

    public static function getById(int $id): ?Periode
    {
        $sql = "SELECT * FROM periode WHERE id = :id";
        $ligne = Database::executeQuery($sql, ['id' => $id]);

        return $ligne ? self::depuisTableau($ligne) : null;
    }
}
