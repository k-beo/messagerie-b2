<?php

declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class ConversationUser extends Entity
{
    protected array $_accessible = [
        'conversation_id' => true,
        'user_id' => true,
        'joined_at' => true,
    ];
}