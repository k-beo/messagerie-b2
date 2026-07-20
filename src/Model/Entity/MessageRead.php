<?php

declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class MessageRead extends Entity
{
    protected array $_accessible = [
        'message_id' => true,
        'user_id' => true,
        'read_at' => true,
    ];
}