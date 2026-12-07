<?php

namespace App\Controller;

use App\Entity\Vehicule;
use App\Entity\Moniteur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_MONITEUR')]
final class VehiculeController extends AbstractController
{
    #[Route('/vehicule', name: 'app_vehicule')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        // Récupérer le profil du moniteur connecté
        $moniteur = $entityManager
            ->getRepository(Moniteur::class)
            ->findOneBy(['user' => $user]);

        if (!$moniteur) {
            throw $this->createNotFoundException(
                'Profil moniteur introuvable.'
            );
        }

        // Afficher uniquement les véhicules de ce moniteur
        $vehicules = $entityManager
            ->getRepository(Vehicule::class)
            ->findBy(['moniteur' => $moniteur]);

        return $this->render('vehicule/index.html.twig', [
            'vehicules' => $vehicules,
        ]);
    }

    #[Route('/vehicule/new', name: 'app_vehicule_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $vehicule = new Vehicule();

        if ($request->isMethod('POST')) {

            $user = $this->getUser();

            // Récupérer le moniteur connecté
            $moniteur = $entityManager
                ->getRepository(Moniteur::class)
                ->findOneBy(['user' => $user]);

            if (!$moniteur) {
                $this->addFlash(
                    'danger',
                    'Aucun profil moniteur associé à votre compte.'
                );

                return $this->redirectToRoute('app_vehicule_new');
            }

            // Récupérer les données du formulaire
            $vehicule->setMarque($request->request->get('marque'));
            $vehicule->setModele($request->request->get('modele'));
            $vehicule->setMatricule($request->request->get('matricule'));
            $vehicule->setType($request->request->get('type'));

            $vehicule->setDisponible(
                $request->request->get('disponible') === '1'
            );

            // Associer automatiquement le véhicule au moniteur connecté
            $vehicule->setMoniteur($moniteur);

            $entityManager->persist($vehicule);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Véhicule ajouté avec succès !'
            );

            return $this->redirectToRoute('app_vehicule');
        }

        return $this->render('vehicule/new.html.twig', [
            'vehicule' => $vehicule,
        ]);
    }
}
