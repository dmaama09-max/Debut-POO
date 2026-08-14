<?php
require_once dirname(__DIR__) . "/Model/Classe.php";
require_once dirname(__DIR__) . "/Model/Matiere.php";
require_once dirname(__DIR__) . "/Model/Periode.php";
require_once dirname(__DIR__) . "/Model/Evaluation.php";





class NotesController
{
    public function acceuil(): void
    {
        $classes = Classe::getAll();
        $matieres = Matiere::getAll();
        $periodes = Periode::getAll();

        $moyenneClasse = ['moyenne_classe' => null];

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $classeId = (int) ($_POST['classe'] ?? 0);
            $matiereId = (int) ($_POST['matiere'] ?? 0);
            $periodeId = (int) ($_POST['periode'] ?? 0);

            if ($classeId > 0 && $matiereId > 0 && $periodeId > 0) {
                $moyenneClasse = [
                    'moyenne_classe' => Evaluation::getMoyenneClasse($classeId, $matiereId, $periodeId)
                ];
            }
        }

        require dirname(__DIR__) . "/View/saisieNotes.html.php";
    }
}
