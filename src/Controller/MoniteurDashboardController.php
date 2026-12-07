<?php

namespace App\Controller;

use App\Entity\Formation;
use App\Entity\Moniteur;
use App\Entity\Seance;
use App\Entity\Vehicule;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_MONITEUR')]
final class MoniteurDashboardController extends AbstractController
{
    #[Route('/moniteur/dashboard', name: 'moniteur_dashboard')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException('Utilisateur non connecté.');
        }

        $moniteur = $entityManager
            ->getRepository(Moniteur::class)
            ->findOneBy(['user' => $user]);

        if (!$moniteur) {
            throw $this->createNotFoundException('Profil moniteur introuvable.');
        }

        $formations = $entityManager
            ->getRepository(Formation::class)
            ->findBy(['moniteur' => $moniteur], ['id' => 'DESC']);

        $seances = $entityManager
            ->getRepository(Seance::class)
            ->findBy(['moniteur' => $moniteur]);

        $vehicules = $entityManager
            ->getRepository(Vehicule::class)
            ->findBy(['moniteur' => $moniteur]);

        return $this->render('moniteur_dashboard/index.html.twig', [
            'moniteur' => $moniteur,
            'totalFormations' => count($formations),
            'totalSeances' => count($seances),
            'totalVehicules' => count($vehicules),
            'formations' => $formations,
            'seances' => $seances,
            'vehicules' => $vehicules,
        ]);
    }
}