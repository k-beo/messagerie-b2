<?php
 
declare(strict_types=1);
 
namespace App\Model\Table;
 
use Cake\ORM\Table;

 use Cake\Validation\Validator;
 
class FriendshipsTable extends Table

 {

     public function initialize(array $config): void

     {

         parent::initialize($config);
 
        $this->setTable('friendships');

         $this->setDisplayField('id');

         $this->setPrimaryKey('id');
 
        $this->addBehavior('Timestamp');
 
        $this->belongsTo('Senders', [

             'className' => 'Users',

             'foreignKey' => 'sender_id',

         ]);
 
        $this->belongsTo('Receivers', [

             'className' => 'Users',

             'foreignKey' => 'receiver_id',

         ]);

     }
 
    public function validationDefault(Validator $validator): Validator

     {

         $validator

             ->integer('sender_id')

             ->requirePresence('sender_id', 'create')

             ->notEmptyString('sender_id');
 
        $validator

             ->integer('receiver_id')

             ->requirePresence('receiver_id', 'create')

             ->notEmptyString('receiver_id');
 
        $validator

             ->scalar('status')

             ->maxLength('status', 20)

             ->notEmptyString('status');
 
        return $validator;

     }

 }