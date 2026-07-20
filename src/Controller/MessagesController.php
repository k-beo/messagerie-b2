<?php

declare(strict_types=1);

namespace App\Controller;

class MessagesController extends AppController
{
    public function index()
    {
        $messages = $this->Messages
            ->find()
            ->contain(['Conversations', 'Senders'])
            ->orderBy(['Messages.created' => 'ASC'])
            ->all();

        $this->set(compact('messages'));
    }

    public function add($conversationId = null)
{
    $message = $this->Messages->newEmptyEntity();

    if ($conversationId !== null) {
        $message->conversation_id = $conversationId;
    }

    if ($this->request->is('post')) {
        $message = $this->Messages->patchEntity(
            $message,
            $this->request->getData()
        );

        if ($this->Messages->save($message)) {
            $this->Flash->success('Le message a bien été envoyé.');

            return $this->redirect([
                'controller' => 'Conversations',
                'action' => 'view',
                $message->conversation_id,
            ]);
        }

        $this->Flash->error(
            'Le message n’a pas pu être envoyé.'
        );
    }

    $conversations = $this->Messages
        ->Conversations
        ->find('list')
        ->all();

    $senders = $this->Messages
        ->Senders
        ->find('list')
        ->all();

    $this->set(compact(
        'message',
        'conversations',
        'senders'
    ));
}

public function delete($id = null)
{
    $this->request->allowMethod(['post']);

    $message = $this->Messages->get($id);

    $conversationId = $message->conversation_id;

    if ($this->Messages->delete($message)) {
        $this->Flash->success('Le message a été supprimé.');
    } else {
        $this->Flash->error('Le message n’a pas pu être supprimé.');
    }

    return $this->redirect([
        'controller' => 'Conversations',
        'action' => 'view',
        $conversationId,
    ]);
}

}