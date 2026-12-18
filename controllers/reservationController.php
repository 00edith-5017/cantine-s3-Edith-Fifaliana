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

    public function checkReservation(): void
    {
        $data = Flight::request()->data;

        $nom = (string) ($data['client'] ?? '');
        $nbCouvert = (string) ($data['couverts'] ?? '');
        $menu = (string) ($data['menu'] ?? '');

        $res = $this->checkNomCouvert($nom, $nbCouvert);
        if (!$res['valide']) {
            echo $res['erreur'];
            return;
        }

        /** @var PDO $pdo */
        $pdo = Flight::get('db');
        if (!$this->menuExiste($pdo, $menu)) {
            echo 'Menu introuvable.';
            return;
        }

        Flight::render('validation');
    }
}