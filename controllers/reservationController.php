<?php

declare(strict_types=1);

namespace Controllers;

use DateTimeImmutable;
use Flight;
use PDO;

class ReservationController
{
    public function checkPremierJour(string $premierDate, string $dateJour): array
    {
        $debut = trim($premierDate);
        $aujourdhui = trim($dateJour);

        if ($debut === '' || $aujourdhui === '') {
            return [
                'valide' => false,
                'erreur' => 'R2 : veuillez renseigner le premier jour et la date du jour.',
            ];
        }

        $dtDebut = DateTimeImmutable::createFromFormat('!Y-m-d', $debut);
        $dtJour = DateTimeImmutable::createFromFormat('!Y-m-d', $aujourdhui);

        if (
            $dtDebut === false || $dtDebut->format('Y-m-d') !== $debut
            || $dtJour === false || $dtJour->format('Y-m-d') !== $aujourdhui
        ) {
            return [
                'valide' => false,
                'erreur' => 'R2 : date invalide.',
            ];
        }

        $joursDebut = intdiv($dtDebut->getTimestamp(), 86400);
        $joursJour = intdiv($dtJour->getTimestamp(), 86400);

        if (($joursDebut - $joursJour) < 2) {
            return [
                'valide' => false,
                'erreur' => 'R2 : le premier jour doit être au moins 2 jours après la date du jour.',
            ];
        }

        return [
            'valide' => true,
            'erreur' => null,
        ];
    }
   public function getMontantR5(
        PDO $pdo,
        int $nbCouvert,
        string $codeMenu,
        string $datePremier,
        string $dateDernier,
        string $dateAujourdhui
    ): int {
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code LIMIT 1');
        $stmt->execute(['code' => trim($codeMenu)]);
        $prixUnitaire = $stmt->fetchColumn();

        if ($prixUnitaire === false) {
            throw new RuntimeException('R5 : menu introuvable pour le calcul du montant.');
        }

        $nbJours = $this->differenceDate($datePremier, $dateDernier);
        $repas = $nbCouvert * $nbJours;
        $prixBase = $repas * (int) $prixUnitaire;

        $dtPremier = DateTimeImmutable::createFromFormat('!Y-m-d', trim($datePremier));
        $dtJour = DateTimeImmutable::createFromFormat('!Y-m-d', trim($dateAujourdhui));

        if ($dtPremier === false || $dtJour === false) {
            throw new RuntimeException('R5 : dates invalides pour le calcul de l’écart.');
        }

        $ecart = intdiv($dtPremier->getTimestamp(), 86400) - intdiv($dtJour->getTimestamp(), 86400);

        $montant = ($ecart >= 2 && $ecart <= 4)
            ? (int) round($prixBase * 1.10)
            : $prixBase;

        if ($repas >= 100) {
            $montant = (int) round($montant * 0.90);
        }

        return $montant;
    }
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
        $data = Flight::request()->data;

        $saisie = [
            'client' => (string) ($data['client'] ?? ''),
            'menu' => (string) ($data['menu'] ?? ''),
            'couverts' => (string) ($data['couverts'] ?? ''),
            'date_debut' => (string) ($data['date_debut'] ?? ''),
            'date_fin' => (string) ($data['date_fin'] ?? ''),
        ];
        $dateJour = trim((string) ($data['date_jour'] ?? '2026-03-02'));
        if ($dateJour === '') {
            $dateJour = '2026-03-02';
        }

        /** @var PDO $pdo */
        $pdo = Flight::get('db');

        $resNomCouvert = $this->checkNomCouvert($saisie['client'], $saisie['couverts']);
        if (!$resNomCouvert['valide']) {
            Flight::render('validation', [
                'message' => $resNomCouvert['erreur'],
                'type' => 'erreur',
                'saisie' => $saisie,
                'date_jour' => $dateJour,
            ]);
            return;
        }

        if (!$this->menuExiste($pdo, $saisie['menu'])) {
            Flight::render('validation', [
                'message' => 'R1 : menu introuvable.',
                'type' => 'erreur',
                'saisie' => $saisie,
                'date_jour' => $dateJour,
            ]);
            return;
        }

        $resPremierJour = $this->checkPremierJour($saisie['date_debut'], $dateJour);
        if (!$resPremierJour['valide']) {
            Flight::render('validation', [
                'message' => $resPremierJour['erreur'],
                'type' => 'erreur',
                'saisie' => $saisie,
                'date_jour' => $dateJour,
            ]);
            return;
        }

        $difference = $this->differenceDate($saisie['date_debut'], $saisie['date_fin']);

     if ($difference > 5) {
            Flight::render('validation', [
                'message' => 'R3 : réservation refusée, elle dure ' . $difference . ' jours.',
                'type' => 'erreur',
                'saisie' => $saisie,
                'date_jour' => $dateJour,
            ]);
            return;
        }

        try {
            $montant = $this->getMontantR5(
                $pdo,
                $resNomCouvert['couverts'],
                $saisie['menu'],
                $saisie['date_debut'],
                $saisie['date_fin'],
                $dateJour
            );
        } catch (RuntimeException $e) {
            Flight::render('validation', [
                'message' => $e->getMessage(),
                'type' => 'erreur',
                'saisie' => $saisie,
                'date_jour' => $dateJour,
            ]);
            return;
        }
             if ($difference == 0) {
            Flight::render('validation', [
                'message' => 'Reservation fait une seul journer',
                'type' => 'succes',
                'saisie' => $saisie,
                'date_jour' => $dateJour,
            ]);
            return;
        }

        $message = $difference === 1
            ? 'Réservation valide (1 journée).'
            : 'Réservation valide.';

        Flight::render('validation', [
            'message' => $message,
            'type' => 'succes',
            'montant' => $montant,
            'saisie' => $saisie,
            'date_jour' => $dateJour,
        ]);

   

    }
}