<?php
require_once dirname(__DIR__) . "/Config/database.php";

class Eleve
{
    public ?int $id;
    public string $nom;
    public string $prenom;

    public function __construct(?int $id = null, string $nom = "", string $prenom = "")
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
    }
    public function __toString(): string
    {
        return $this->prenom . " " . $this->nom;
    }

    public static function depuisTableau(array $donnees): Eleve
    {
        return new Eleve(
            (int) $donnees['id'],
            $donnees['nom'],
            $donnees['prenom']
        );
    }

    public static function getAll(): array
    {
        $sql = "SELECT * FROM eleve ORDER BY nom, prenom";
        $lignes = Database::query($sql, false);

        $eleves = [];
        foreach ($lignes as $ligne) {
            $eleves[] = self::depuisTableau($ligne);
        }

        return $eleves;
    }

    public static function getById(int $id): ?Eleve
    {
        $sql = "SELECT * FROM eleve WHERE id = :id";
        $ligne = Database::executeQuery($sql, ['id' => $id]);

        return $ligne ? self::depuisTableau($ligne) : null;
    }

    public static function getByClasseId(int $classeId, int $anneeScolaireId): array
    {
        $sql = "
            SELECT e.*
            FROM eleve e
            JOIN inscription i ON i.eleve_id = e.id
            WHERE i.classe_id = :classe_id
            AND i.annee_scolaire_id = :annee_scolaire_id
            ORDER BY e.nom, e.prenom
        ";

        $lignes = Database::executeQuery($sql, [
            'classe_id' => $classeId,
            'annee_scolaire_id' => $anneeScolaireId
        ], false);

        $eleves = [];
        foreach ($lignes as $ligne) {
            $eleves[] = self::depuisTableau($ligne);
        }

        return $eleves;
    }
}
