<?php

declare(strict_types=1);

namespace App\Controller;

class MessageReadsController extends AppController
{
    public function index()
    {
        $messageReads = $this->MessageReads
            ->find()
            ->contain([
                'Messages' => [
                    'Conversations',
                    'Senders',
                ],
                'Users',
            ])
            ->orderBy([
                'MessageReads.read_at' => 'DESC',
            ])
            ->all();

        $this->set(compact('messageReads'));
    }

    public function add($messageId = null)
{
    $messageRead = $this->MessageReads->newEmptyEntity();

    if ($messageId !== null) {
        $messageRead->message_id = $messageId;
    }

    if ($this->request->is('post')) {
        $messageRead = $this->MessageReads->patchEntity(
            $messageRead,
            $this->request->getData()
        );

        $messageRead->read_at = date('Y-m-d H:i:s');

        if ($this->MessageReads->save($messageRead)) {
            $message = $this->MessageReads
                ->Messages
                ->get($messageRead->message_id);

            $this->Flash->success(
                'Le message a été marqué comme lu.'
            );

            return $this->redirect([
                'controller' => 'Conversations',
                'action' => 'view',
                $message->conversation_id,
            ]);
        }

        $this->Flash->error(
            'La confirmation de lecture n’a pas pu être enregistrée.'
        );
    }

    $messages = $this->MessageReads
        ->Messages
        ->find('list', [
            'keyField' => 'id',
            'valueField' => 'content',
        ])
        ->all();

    $users = $this->MessageReads
        ->Users
        ->find('list')
        ->all();

    $this->set(compact(
        'messageRead',
        'messages',
        'users'
    ));
}

}