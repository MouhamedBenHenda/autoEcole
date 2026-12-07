<?php

namespace App\Controller;

use App\Entity\Eleve;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use App\Entity\Moniteur;
class UserController extends AbstractController
{
    #[Route('/user', name: 'app_user')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $users = $entityManager->getRepository(User::class)->findAll();

        return $this->render('user/index.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/signup', name: 'app_signup', methods: ['GET', 'POST'])]
    #[Route('/signup', name: 'app_signup', methods: ['GET', 'POST'])]
    public function signup(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        if ($request->isMethod('POST')) {
            $role = trim((string) $request->request->get('role', 'ELEVE'));
            $firstName = trim((string) $request->request->get('firstName', ''));
            $lastName = trim((string) $request->request->get('lastName', ''));
            $email = trim((string) $request->request->get('email', ''));
            $password = (string) $request->request->get('password', '');
            $phone = trim((string) $request->request->get('phone', ''));

            if ($firstName === '' || $lastName === '' || $email === '' || $password === '' || $phone === '') {
                $this->addFlash('error', 'Tous les champs obligatoires doivent être remplis.');
                return $this->redirectToRoute('app_signup');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->addFlash('error', 'Adresse email invalide.');
                return $this->redirectToRoute('app_signup');
            }

            if (!preg_match('/^[0-9]{8}$/', $phone)) {
                $this->addFlash('error', 'Le téléphone doit contenir exactement 8 chiffres.');
                return $this->redirectToRoute('app_signup');
            }

            $existingUser = $entityManager
                ->getRepository(User::class)
                ->findOneBy(['email' => $email]);

            if ($existingUser) {
                $this->addFlash('error', 'Cet email existe déjà.');
                return $this->redirectToRoute('app_signup');
            }

            // --- CAS 1 : INSCRIPTION MONITEUR ---
            if ($role === 'MONITEUR') {
                $specialite = trim((string) $request->request->get('specialite', ''));

                if ($specialite === '') {
                    $this->addFlash('error', 'La spécialité est obligatoire pour un moniteur.');
                    return $this->redirectToRoute('app_signup');
                }

                if ($entityManager->getRepository(Moniteur::class)->findOneBy(['email' => $email])) {
                    $this->addFlash('error', 'Cet email existe déjà chez un moniteur.');
                    return $this->redirectToRoute('app_signup');
                }

                $user = new User();
                $user->setFirstName($firstName);
                $user->setLastName($lastName);
                $user->setEmail($email);
                $user->setPhone($phone);
                $user->setRoles(['ROLE_MONITEUR']);
                $user->setPassword($passwordHasher->hashPassword($user, $password));

                $moniteur = new Moniteur();
                $moniteur->setNom($lastName);
                $moniteur->setPrenom($firstName);
                $moniteur->setEmail($email);
                $moniteur->setTelephone($phone);
                $moniteur->setSpecialite($specialite);
                $moniteur->setUser($user);

                $entityManager->persist($user);
                $entityManager->persist($moniteur);
                $entityManager->flush();

                $this->addFlash('success', 'Compte moniteur créé ! Connectez-vous.');

                return $this->redirectToRoute('app_login');
            }

            // --- CAS 2 : INSCRIPTION ÉLÈVE (inchangé) ---
            $dateNaissance = (string) $request->request->get('dateNaissance', '');
            $adresse = trim((string) $request->request->get('adresse', ''));

            if ($dateNaissance === '' || $adresse === '') {
                $this->addFlash('error', 'Tous les champs sont obligatoires.');
                return $this->redirectToRoute('app_signup');
            }

            $date = \DateTime::createFromFormat('!Y-m-d', $dateNaissance);
            if (!$date || $date->format('Y-m-d') !== $dateNaissance) {
                $this->addFlash('error', 'Date de naissance invalide.');
                return $this->redirectToRoute('app_signup');
            }

            $user = new User();
            $user->setFirstName($firstName);
            $user->setLastName($lastName);
            $user->setEmail($email);
            $user->setPhone($phone);
            $user->setRoles(['ROLE_ELEVE']);
            $user->setPassword($passwordHasher->hashPassword($user, $password));

            $eleve = new Eleve();
            $eleve->setNom($lastName);
            $eleve->setPrenom($firstName);
            $eleve->setEmail($email);
            $eleve->setTelephone($phone);
            $eleve->setDateNaissance($date);
            $eleve->setAdresse($adresse);

            $user->addEleve($eleve);

            $entityManager->persist($user);
            $entityManager->persist($eleve);
            $entityManager->flush();

            $this->addFlash('success', 'Inscription réussie ! Connectez-vous.');

            return $this->redirectToRoute('app_login');
        }

        return $this->render('user/signup.html.twig');
    }

    #[Route('/login', name: 'app_login', methods: ['GET', 'POST'])]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('user/signin.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('Interceptée par le firewall Symfony.');
    }
    #[Route('/admin/moniteur/ajouter', name: 'app_moniteur_add', methods: ['GET', 'POST'])]
public function addMoniteur(
    Request $request,
    EntityManagerInterface $entityManager,
    UserPasswordHasherInterface $passwordHasher
): Response {
    if ($request->isMethod('POST')) {

        $nom = trim((string) $request->request->get('nom'));
        $prenom = trim((string) $request->request->get('prenom'));
        $email = trim((string) $request->request->get('email'));
        $telephone = trim((string) $request->request->get('telephone'));
        $specialite = trim((string) $request->request->get('specialite'));
        $password = (string) $request->request->get('password');

        if (
            $nom === '' || $prenom === '' || $email === '' ||
            $telephone === '' || $specialite === '' || $password === ''
        ) {
            $this->addFlash('error', 'Tous les champs sont obligatoires.');
            return $this->redirectToRoute('app_moniteur_add');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->addFlash('error', 'Email invalide.');
            return $this->redirectToRoute('app_moniteur_add');
        }

        if (!preg_match('/^[0-9]{8}$/', $telephone)) {
            $this->addFlash('error', 'Le téléphone doit contenir 8 chiffres.');
            return $this->redirectToRoute('app_moniteur_add');
        }

        if ($entityManager->getRepository(User::class)->findOneBy(['email' => $email])) {
            $this->addFlash('error', 'Cet email possède déjà un compte.');
            return $this->redirectToRoute('app_moniteur_add');
        }

        if ($entityManager->getRepository(Moniteur::class)->findOneBy(['email' => $email])) {
            $this->addFlash('error', 'Cet email existe déjà chez un moniteur.');
            return $this->redirectToRoute('app_moniteur_add');
        }

        $user = new User();
        $user->setFirstName($prenom);
        $user->setLastName($nom);
        $user->setEmail($email);
        $user->setPhone($telephone);
        $user->setRoles(['ROLE_MONITEUR']);
        $user->setPassword(
            $passwordHasher->hashPassword($user, $password)
        );

        $moniteur = new Moniteur();
        $moniteur->setNom($nom);
        $moniteur->setPrenom($prenom);
        $moniteur->setEmail($email);
        $moniteur->setTelephone($telephone);
        $moniteur->setSpecialite($specialite);
        $moniteur->setUser($user);

        $entityManager->persist($user);
        $entityManager->persist($moniteur);
        $entityManager->flush();

        $this->addFlash('success', 'Moniteur créé avec succès.');

        return $this->redirectToRoute('app_moniteur_add');
    }

    return $this->render('moniteur/add.html.twig');
}
}