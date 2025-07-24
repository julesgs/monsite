<?php

namespace App\Controller;

use App\Entity\IdentifiantAction;
use App\Form\IdentifiantActionType;
use App\Repository\IdentifiantActionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/idaction')]
final class IdentifiantActionController extends AbstractController
{
    #[Route(name: 'app_identifiant_action_index', methods: ['GET'])]
    public function index(IdentifiantActionRepository $identifiantActionRepository): Response
    {
        return $this->render('identifiant_action/index.html.twig', [
            'identifiant_actions' => $identifiantActionRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_identifiant_action_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $identifiantAction = new IdentifiantAction();
        $form = $this->createForm(IdentifiantActionType::class, $identifiantAction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($identifiantAction);
            $entityManager->flush();

            return $this->redirectToRoute('app_identifiant_action_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('identifiant_action/new.html.twig', [
            'identifiant_action' => $identifiantAction,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_identifiant_action_show', methods: ['GET'])]
    public function show(IdentifiantAction $identifiantAction): Response
    {
        return $this->render('identifiant_action/show.html.twig', [
            'identifiant_action' => $identifiantAction,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_identifiant_action_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, IdentifiantAction $identifiantAction, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(IdentifiantActionType::class, $identifiantAction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_identifiant_action_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('identifiant_action/edit.html.twig', [
            'identifiant_action' => $identifiantAction,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_identifiant_action_delete', methods: ['POST'])]
    public function delete(Request $request, IdentifiantAction $identifiantAction, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$identifiantAction->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($identifiantAction);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_identifiant_action_index', [], Response::HTTP_SEE_OTHER);
    }
}
