<?php

namespace App\Controller\Dev;

use App\DataFixtures\UserFixtures;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Provides a simplistic user mock login without any authentication for development only.
 * The navbar renders @see InsecureDevLoginController::userDropdownFragment() as an embedded controller,
 * which creates a dropdown menu for quick switching between users.
 *
 * All users are fetched from the database and logged in via their email address.
 * Developers can add/remove users as needed.
 *
 * @see UserFixtures
 */
#[Route('/_insecure_dev_login')]
final class InsecureDevLoginController extends AbstractController
{
    /**
     * Used to safeguard this controller's function from accidental use outside development mode.
     */
    private function guardDevMode(): void
    {
        if ($this->getParameter('kernel.environment') !== 'dev') {
            throw $this->createNotFoundException();
        }
    }

    #[Route('/login', name: 'app_dev_insecure_login', methods: ['POST'])]
    public function login(Request $request, UserRepository $userRepository, Security $security): Response
    {
        $this->guardDevMode();
        $email = trim($request->request->get('email'));
        $user = $userRepository->findOneBy(['email' => $email]);
        if (!$user) {
            throw $this->createNotFoundException();
        }
        $security->login($user);

        return $this->redirectToRoute('app_homepage');
    }

    #[Route('/logout', name: 'app_dev_insecure_logout', methods: ['GET'])]
    public function logout(Security $security): Response
    {
        $this->guardDevMode();
        $security->logout(validateCsrfToken: false);

        return $this->redirectToRoute('app_homepage');
    }

    public function userDropdownFragment(UserRepository $userRepository): Response
    {
        $this->guardDevMode();
        $users = $userRepository->findAll();

        return $this->render('dev/insecure_dev_login/user_dropdown.html.twig', [
            'users' => $users,
        ]);
    }
}
