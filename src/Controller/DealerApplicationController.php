<?php

namespace App\Controller;

use App\Entity\Dealer;
use App\Entity\User;
use App\Form\DealerType;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * This controller implements the user-facing pages to create and edit their application as a Dealer.
 * A user must be logged in to use this.
 */
#[Route('/dealer-application')]
#[IsGranted('ROLE_USER')]
final class DealerApplicationController extends AbstractController
{
    #[Route('/', name: 'app_dealer_index')]
    public function index(#[CurrentUser] User $user): Response
    {
        /** @var Dealer[]|Collection $applications */
        $applications = $user->getDealers();

        return $this->render('dealer_application/index.html.twig', [
            'applications' => $applications,
        ]);
    }

    #[Route('/create', name: 'app_dealer_create', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_dealer_edit', methods: ['GET', 'POST'])]
    public function form(Request $request,
        ?Dealer $dealer,
        EntityManagerInterface $entityManager,
        #[CurrentUser] User $user,
    ): Response {
        $dealer = $dealer ?? new Dealer()->setUser($user);
        if ($dealer->getUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(DealerType::class, $dealer);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($dealer);
            $entityManager->flush();

            return $this->redirectToRoute('app_dealer_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('dealer_application/form.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_dealer_delete', methods: ['POST'])]
    public function delete(Request $request, Dealer $dealer, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$dealer->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($dealer);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_dealer_index', [], Response::HTTP_SEE_OTHER);
    }
}
