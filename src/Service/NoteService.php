<?php

namespace App\Service;

use App\Entity\Note;
use App\Event\NoteDeletedEvent;
use App\Repository\NoteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

class NoteService
{
    private EntityManagerInterface $entityManager;
    private NoteRepository $noteRepository;
    private EventDispatcherInterface $eventDispatcher;

    public function __construct(
        EntityManagerInterface $entityManager,
        NoteRepository $noteRepository,
        EventDispatcherInterface $eventDispatcher
    )
    {
        $this->entityManager = $entityManager;
        $this->noteRepository = $noteRepository;
        $this->eventDispatcher = $eventDispatcher;
    }

    public function create(string $title, string $content): Note{
        $note = new Note();
        $note->setTitle($title);
        $note->setContent($content);
        $note->setCreatedAt(new \DateTimeImmutable());

        $this->entityManager->persist($note);
        $this->entityManager->flush();

        return $note;
    }

    public function getAll(): array{
        return $this->noteRepository->findBy([], ['createdAt' => 'DESC']);
    }

    public function get(int $id): ?Note{
        return $this->noteRepository->find($id);
    }

    public function update(note $note): void{
        $this->entityManager->flush();
    }

    public function delete(Note $Note): void
    {
        $this->entityManager->remove($Note);
        $this->entityManager->flush();

        $this->eventDispatcher->dispatch(new NoteDeletedEvent($Note));
    }
}
