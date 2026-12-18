<?php

declare(strict_types=1);

namespace Controllers;

use Flight;
use PDO;

class ReservationController
{
    public function checkNomCouvert(string $nom, string $nbCouvert): array
    {
        $nomNettoye = trim($nom);
        $longueurNom = function_exists('mb_strlen')
        ? mb_strlen($nomNettoye, 'UTF-8')
        : preg_match_all('/./u', $nomNettoye);

        if ($longueurNom < 1 || $longueurNom > 40) {
            return [
                'valide' => false,
                'erreur' => 'Le nom du client doit contenir entre 1 et 40 caractères.',
                'nom' => $nomNettoye,
                'couverts' => null,
            ];
        }

        $texteCouvert = trim($nbCouvert);
        if ($texteCouvert === '' || preg_match('/^[0-9]+$/', $texteCouvert) !== 1) {
            return [
                'valide' => false,
                'erreur' => 'Le nombre de couverts doit être un entier entre 1 et 50.',
                'nom' => $nomNettoye,
                'couverts' => null,
            ];
        }

        $couverts = (int) $texteCouvert;
        if ($couverts < 1 || $couverts > 50) {
            return [
                'valide' => false,
                'erreur' => 'Le nombre de couverts doit être compris entre 1 et 50.',
                'nom' => $nomNettoye,
                'couverts' => null,
            ];
        }

        return [
            'valide' => true,
            'erreur' => null,
            'nom' => $nomNettoye,
            'couverts' => $couverts,
        ];
    }

    public function menuExiste(PDO $pdo, string $codeMenu): bool
    {
        $stmt = $pdo->prepare('SELECT 1 FROM menus WHERE code = :code LIMIT 1');
        $stmt->execute(['code' => trim($codeMenu)]);

        return $stmt->fetchColumn() !== false;
    }

    public function avoirCouvertADateDonnee(PDO $pdo, $date, $dateDebut, $dateFin)
    {
        $st = $pdo->prepare('SELECT couverts FROM reservations WHERE ? BETWEEN ? AND ?');
        $st->execute([$date, $dateDebut, $dateFin]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function checkDisponibilite($date, $dateDebut, $dateFin, $couvertDemander)
    {
       /** @var PDO $pdo */
       $pdo = Flight::get('db');
        return $this->avoirCouvertADateDonnee($pdo, $date, $dateDebut, $dateFin) + $couvertDemander;
    }

    public function differenceDate(String $dateDebut, String $dateFin): int
    {
        $d1 = new \DateTime($dateDebut);
        $d2 = new \DateTime($dateFin);
        if($d2 < $d1)
        {
            throw Exception("la date de fin doit etre apres la date de debut...");
        }
        return $d1->diff($d2)->days + 1;
    }

    public function checkReservation(): void
    {
        /** @var PDO $pdo */
        $pdo = Flight::get('db');
        $data = Flight::request()->data;

        $nom = (string) ($data['client'] ?? '');
        $nbCouvert = (string) ($data['couverts'] ?? '');
        $menu = (string) ($data['menu'] ?? '');

        $dateDebut = (String) $data->date_debut;
        $dateFin = (String) $data->date_fin;
        $difference = $this->differenceDate($dateDebut, $dateFin);

        $date = (String) $data->date_jour;

        if($this->checkDisponibilite($date, $dateDebut, $dateFin, $nbCouvert) > 120)
        {
            echo 'refuse le nombre de couvert demander depasse le nombre de couvert disponible a ce jour';
            return;
        }

        $res = $this->checkNomCouvert($nom, $nbCouvert);
        if (!$res['valide']) {
            echo $res['erreur'];
            return;
        }

        if (!$this->menuExiste($pdo, $menu)) {
            echo 'Menu introuvable.';
            return;
        }

        if($difference > 5)
        {
            echo 'reservation refusee c.est a' . $difference . ' jours ';
            return;
        }

        if($difference == 0)
        {
            echo 'Reservation fait une seul journer';
            return;
        }

        Flight::render('validation');
    }
}