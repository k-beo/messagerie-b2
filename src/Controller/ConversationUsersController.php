<?php

declare(strict_types=1);

namespace App\Controller;

class ConversationUsersController extends AppController
{
    public function index()
    {
        $conversationUsers = $this->ConversationUsers
            ->find()
            ->contain(['Conversations', 'Users'])
            ->all();

        $this->set(compact('conversationUsers'));
    }

    public function add($conversationId = null)
{
    $conversationUser = $this->ConversationUsers->newEmptyEntity();

    if ($conversationId !== null) {
        $conversationUser->conversation_id = $conversationId;
    }

    if ($this->request->is('post')) {
        $conversationUser = $this->ConversationUsers->patchEntity(
            $conversationUser,
            $this->request->getData()
        );

        $conversationUser->joined_at = date('Y-m-d H:i:s');

        if ($this->ConversationUsers->save($conversationUser)) {
            $this->Flash->success(
                'L’utilisateur a été ajouté à la conversation.'
            );

            return $this->redirect([
                'controller' => 'Conversations',
                'action' => 'view',
                $conversationUser->conversation_id,
            ]);
        }

        $this->Flash->error(
            'L’utilisateur n’a pas pu être ajouté.'
        );
    }

    $conversations = $this->ConversationUsers
        ->Conversations
        ->find('list')
        ->all();

    $users = $this->ConversationUsers
        ->Users
        ->find('list')
        ->all();

    $this->set(compact(
        'conversationUser',
        'conversations',
        'users'
    ));
}

}