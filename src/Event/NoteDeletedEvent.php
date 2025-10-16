<?php

namespace App\Event;

use App\Entity\Note;

final class NoteDeletedEvent
{
    public function __construct(private Note $note){}

    public function getNote(): Note{
        return $this->note;
    }
}
