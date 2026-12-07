<?php

namespace App\Controller;

use App\Entity\Formation;
use App\Entity\Moniteur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class FormationController extends AbstractController
{
    #[Route('/formation', name: 'app_formation')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $formations = $entityManager
            ->getRepository(Formation::class)
            ->findAll();

        return $this->render('formation/index.html.twig', [
            'formations' => $formations,
        ]);
    }

    #[Route('/formation/new', name: 'app_formation_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_MONITEUR')]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {

        $formation = new Formation();

        if ($request->isMethod('POST')) {

            // 1. Récupérer l'utilisateur authentifié
            $user = $this->getUser();

            // 2. Récupérer le moniteur associé à cet utilisateur
            $moniteur = $entityManager
                ->getRepository(Moniteur::class)
                ->findOneBy(['user' => $user]);

            // 3. Vérifier que le profil moniteur existe
            if (!$moniteur) {
                $this->addFlash(
                    'danger',
                    'Aucun profil moniteur associé à votre compte.'
                );

                return $this->redirectToRoute('app_formation_new');
            }

            // 4. Récupérer les données du formulaire
            $formation->setName($request->request->get('name'));
            $formation->setDescription($request->request->get('description'));
            $formation->setPermisType($request->request->get('permisType'));
            $formation->setPrice((float) $request->request->get('price'));
            $formation->setDuration((int) $request->request->get('duration'));

            // 5. Associer automatiquement le moniteur connecté
            $formation->setMoniteur($moniteur);

            // 6. Associer l'utilisateur connecté si cette relation existe
            $formation->setUser($user);

            // 7. Enregistrer dans la base de données
            $entityManager->persist($formation);
            $entityManager->flush();

            $this->addFlash('success', 'Formation ajoutée avec succès !');

            return $this->redirectToRoute('app_formation');
        }

        return $this->render('formation/new.html.twig', [
            'formation' => $formation,
        ]);
    }
}
