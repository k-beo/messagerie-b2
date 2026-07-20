<?php

declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class UsersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('username');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('SentFriendships', [
    'className' => 'Friendships',
    'foreignKey' => 'sender_id',
]);

$this->hasMany('ReceivedFriendships', [
    'className' => 'Friendships',
    'foreignKey' => 'receiver_id',
]);

$this->hasMany('ConversationUsers', [
    'foreignKey' => 'user_id',
]);

$this->hasMany('SentMessages', [
    'className' => 'Messages',
    'foreignKey' => 'sender_id',
]);

$this->hasMany('MessageReads', [
    'foreignKey' => 'user_id',
]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('username')
            ->maxLength('username', 50)
            ->requirePresence('username', 'create')
            ->notEmptyString('username');

        $validator
            ->email('email')
            ->maxLength('email', 191)
            ->requirePresence('email', 'create')
            ->notEmptyString('email');

        $validator
            ->scalar('password')
            ->maxLength('password', 255)
            ->requirePresence('password', 'create')
            ->notEmptyString('password');

        return $validator;
    }
}