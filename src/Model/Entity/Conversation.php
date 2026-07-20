<?php

declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Conversation extends Entity
{
    protected array $_accessible = [
        'name' => true,
        'type' => true,
        'created' => true,
        'modified' => true,
    ];
}