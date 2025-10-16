<?php

namespace App\EventSubscriber;

use App\Event\NoteDeletedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class NoteDeletedSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly MailerInterface $mailer,
    ){}

    public static function getSubscribedEvents() : array
    {
        return [
            NoteDeletedEvent::class => 'onNoteDeleted',
        ];
    }

        public function onNoteDeleted(NoteDeletedEvent $event): void
        {
            $note = $event->getNote();

            $to = 'user@example.com';

            if(!$to) {
                return;
            }

            $email = new Email()
                ->from('noreply@noteapp.test')
                ->to($to)
                ->subject('Note deleted')
                ->text(sprintf("Note '%s' has been deleted.", $note->getTitle()));

            $this->mailer->send($email);
        }
}
