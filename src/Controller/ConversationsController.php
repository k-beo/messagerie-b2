<?php

declare(strict_types=1);

namespace App\Controller;

class ConversationsController extends AppController
{
    public function index()
    {
        $conversations = $this->Conversations
            ->find()
            ->all();

        $this->set(compact('conversations'));
    }

    public function add()
    {
        $conversation = $this->Conversations->newEmptyEntity();

        if ($this->request->is('post')) {
            $conversation = $this->Conversations->patchEntity(
                $conversation,
                $this->request->getData()
            );

            if ($this->Conversations->save($conversation)) {
                $this->Flash->success('La conversation a bien été créée.');

                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(
                'La conversation n’a pas pu être créée.'
            );
        }

        $this->set(compact('conversation'));
    }

    public function view($id = null)
{
    $conversation = $this->Conversations
        ->find()
        ->contain([
            'ConversationUsers' => [
                'Users',
            ],
            'Messages' => [
                'Senders',
            ],
        ])
        ->where([
            'Conversations.id' => $id,
        ])
        ->firstOrFail();

    $this->set(compact('conversation'));
}

public function delete($id = null)
{
    $this->request->allowMethod(['post']);

    $conversation = $this->Conversations->get($id);

    if ($this->Conversations->delete($conversation)) {
        $this->Flash->success('La conversation a été supprimée.');
    } else {
        $this->Flash->error('La conversation n’a pas pu être supprimée.');
    }

    return $this->redirect(['action' => 'index']);
}

}