<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Inscription;
use App\Form\InscriptionType;
use App\Repository\EleveRepository;
use App\Repository\InscriptionRepository;
use App\Repository\FormationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ELEVE')]
final class InscriptionController extends AbstractController
{
    #[Route('/inscription', name: 'app_inscription')]
    public function index(
        FormationRepository $formationRepository,
        InscriptionRepository $inscriptionRepository,
        EleveRepository $eleveRepository
    ): Response {

        $user = $this->getUser();

        $eleve = $eleveRepository->findOneBy([
            'user' => $user
        ]);

        if (!$eleve) {
            throw $this->createAccessDeniedException(
                'Profil élève introuvable.'
            );
        }

        $formations = $formationRepository->findAll();

        $inscriptions = $inscriptionRepository->findBy([
            'eleve' => $eleve
        ]);

        return $this->render('inscription/index.html.twig', [
            'formations' => $formations,
            'inscriptions' => $inscriptions,
        ]);
    }

    #[Route('/inscription/new', name: 'app_inscription_new')]
    public function new(
        Request $request,
        EleveRepository $eleveRepository,
        InscriptionRepository $inscriptionRepository,
        EntityManagerInterface $entityManager
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $eleve = $eleveRepository->findOneBy([
            'user' => $user
        ]);

        if (!$eleve) {
            throw $this->createAccessDeniedException(
                'Profil élève introuvable.'
            );
        }

        $inscription = new Inscription();

        $form = $this->createForm(
            InscriptionType::class,
            $inscription
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $formation = $inscription->getFormation();

            // Vérifier si l'élève est déjà inscrit
            $existe = $inscriptionRepository->findOneBy([
                'eleve' => $eleve,
                'formation' => $formation
            ]);

            if ($existe) {

                $this->addFlash(
                    'warning',
                    'Vous êtes déjà inscrit à cette formation.'
                );

                return $this->redirectToRoute('app_inscription');
            }

            // Remplir automatiquement les informations
            $inscription->setEleve($eleve);
            $inscription->setUser($user);
            $inscription->setDateInscription(new \DateTime());
            $inscription->setStatut('EN_ATTENTE');

            $entityManager->persist($inscription);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Votre demande d inscription a été envoyée avec succès.'
            );

            return $this->redirectToRoute('app_inscription');
        }

        return $this->render('inscription/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
