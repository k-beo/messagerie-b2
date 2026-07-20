<?php

declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Message extends Entity
{
    protected array $_accessible = [
        'conversation_id' => true,
        'sender_id' => true,
        'content' => true,
        'created' => true,
        'modified' => true,
    ];
}