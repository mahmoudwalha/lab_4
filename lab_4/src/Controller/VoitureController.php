<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class VoitureController extends AbstractController
{
    private \PDO $pdo;

    public function __construct()
    {
        try {
            $this->pdo = new \PDO(
                "mysql:host=127.0.0.1;dbname=lab4_bd;charset=utf8mb4",
                "root",
                "",
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                ]
            );
        } catch (\PDOException $e) {
            // pour dev : affiche erreur claire (ou loguer en prod)
            throw new \RuntimeException('PDO connection failed: ' . $e->getMessage());
        }
    }

    // ------------------ LISTE ------------------
    #[Route('/voitures', name: 'voiture_list')]
    public function list(): Response
    {
        $stmt = $this->pdo->query("SELECT * FROM voiture");
        $voitures = $stmt->fetchAll() ?: [];

        return $this->render('voiture/list.html.twig', [
            'voitures' => $voitures,
        ]);
    }

    // ------------------ AJOUT ------------------
    #[Route('/voiture/add', name: 'voiture_add')]
    public function add(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $marque = trim((string)$request->request->get('marque', ''));
            $modele = trim((string)$request->request->get('modele', ''));

            // validation simple
            if ($marque === '' || $modele === '') {
                $this->addFlash('error', 'Marque et modèle requis.');
                return $this->redirectToRoute('voiture_add');
            }

            $stmt = $this->pdo->prepare("INSERT INTO voiture (marque, modele) VALUES (?, ?)");
            $stmt->execute([$marque, $modele]);

            return $this->redirectToRoute('voiture_list');
        }

        return $this->render('voiture/add.html.twig');
    }

    // ------------------ EDIT ------------------
    #[Route('/voiture/{id}/edit', name: 'voiture_edit', requirements: ['id' => '\d+'])]
    public function edit(int $id, Request $request): Response
    {
        $stmt = $this->pdo->prepare("SELECT * FROM voiture WHERE id = ?");
        $stmt->execute([$id]);
        $voiture = $stmt->fetch() ?: null;

        if (!$voiture) {
            throw $this->createNotFoundException("Voiture non trouvée");
        }

        if ($request->isMethod('POST')) {
            $marque = trim((string)$request->request->get('marque', ''));
            $modele = trim((string)$request->request->get('modele', ''));

            if ($marque === '' || $modele === '') {
                $this->addFlash('error', 'Marque et modèle requis.');
                return $this->redirectToRoute('voiture_edit', ['id' => $id]);
            }

            $stmt = $this->pdo->prepare("UPDATE voiture SET marque = ?, modele = ? WHERE id = ?");
            $stmt->execute([$marque, $modele, $id]);

            return $this->redirectToRoute('voiture_list');
        }

        return $this->render('voiture/edit.html.twig', [
            'voiture' => $voiture,
        ]);
    }

    // ------------------ DELETE ------------------
    #[Route('/voiture/{id}/delete', name: 'voiture_delete', requirements: ['id' => '\d+'])]
    public function delete(int $id): Response
    {
        $stmt = $this->pdo->prepare("DELETE FROM voiture WHERE id = ?");
        $stmt->execute([$id]);

        return $this->redirectToRoute('voiture_list');
    }
}
