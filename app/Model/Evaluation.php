<?php
require_once dirname(__DIR__) . "/Config/database.php";

class Evaluation
{
    public ?int $id;
    public float $note;
    public int $inscriptionId;
    public int $matiereClasseId;
    public int $periodeId;

    public function __construct(
        ?int $id = null,
        float $note = 0.0,
        int $inscriptionId = 0,
        int $matiereClasseId = 0,
        int $periodeId = 0
    ) {
        $this->id = $id;
        $this->note = $note;
        $this->inscriptionId = $inscriptionId;
        $this->matiereClasseId = $matiereClasseId;
        $this->periodeId = $periodeId;
    }

  
    
    public static function getMoyenneClasse(int $classeId, int $matiereId, int $periodeId): float
    {
        $sql = "
            SELECT
                ROUND(AVG(e.note), 2) AS moyenne_classe
            FROM evaluation e

            JOIN inscription i
                ON i.id = e.inscription_id

            JOIN matiereClasse mc
                ON mc.id = e.matiere_classe_id

            WHERE i.classe_id = :classe_id
            AND mc.matiere_id = :matiere_id
            AND e.periode_id = :periode_id
        ";

        $resultat = Database::executeQuery(
            $sql,
            [
                'classe_id' => $classeId,
                'matiere_id' => $matiereId,
                'periode_id' => $periodeId
            ]
        );

        return isset($resultat['moyenne_classe']) ? (float) $resultat['moyenne_classe'] : 0.0;
    }
}
