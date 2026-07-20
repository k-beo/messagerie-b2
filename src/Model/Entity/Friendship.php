<?php

declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Friendship extends Entity
{
    protected array $_accessible = [
        'sender_id' => true,
        'receiver_id' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
    ];
}