<?php

namespace App\Controller;

use App\Entity\Note;
use App\Form\NoteType;
use App\Service\NoteService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Attribute\Route;



final class NoteController extends AbstractController
{
    #[Route('/note', name: 'app_note')]
    public function index(NoteService $noteService): Response
    {

        $notes = $noteService->getAll();

        return $this->render('note/index.html.twig', [
            'controller_name' => 'NoteController',
            'notes' => $notes,
        ]);
    }

    #[Route('/note/create', name: 'note_create')]
    public function create(Request $request, NoteService $noteService): Response
    {
        $note = new Note();
        $form = $this->createForm(NoteType::class, $note);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $noteService->create($note->getTitle(), $note->getContent());
            return $this->redirectToRoute('app_note');
        }
        return $this->render('note/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/note/{id}/edit', name: 'note_edit')]
    public function edit(int $id, Request $request, NoteService $noteService): Response{
        $note = $noteService->get($id);
        if (!$note) {
            throw $this->createNotFoundException("Note not found");
        }

        $form = $this->createForm(NoteType::class, $note);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
           $noteService->update($note);
           $this->addFlash('success', 'Note updated');
           return $this->redirectToRoute('app_note');
        }

        return $this->render('note/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/note/{id}/delete', name: 'note_delete', methods: ['POST'])]
    public function delete(int $id, Request $request,NoteService $noteService): Response{
        $Note = $noteService->get($id);
        if (!$Note) {
            throw $this->createNotFoundException("Note not found");
        }

        if ($this->isCsrfTokenValid('delete'.$id, $request->request->get('_token'))) {
            $noteService->delete($Note);
            $this->addFlash('success', 'Note deleted');
        }

        return $this->redirectToRoute('app_note');
    }

    #[Route('/mailtest', name: 'mail_test')]
    public function mailTest(MailerInterface $mailer): Response
    {
        $email = new \Symfony\Component\Mime\Email()
            ->from('noreply@noteapp.test')
            ->to('user@example.com')
            ->subject('Mailtrap SMTP Test')
            ->text('If you see this email in Mailtrap, SMTP integration works!');

        $mailer->send($email);

        return new Response('✅ Test mail sent successfully!');
    }

}
