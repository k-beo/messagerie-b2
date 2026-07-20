<?php

declare(strict_types=1);

namespace App\Controller;

class FriendshipsController extends AppController
{
    public function add($receiverId = null)
    {
        $friendship = $this->Friendships->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = [
                'sender_id' => $this->request->getData('sender_id'),
                'receiver_id' => $receiverId,
                'status' => 'pending',
            ];

            $friendship = $this->Friendships->patchEntity($friendship, $data);

            if ($this->Friendships->save($friendship)) {
                $this->Flash->success('Demande d’ami envoyée.');

                return $this->redirect([
                    'controller' => 'Users',
                    'action' => 'index',
                ]);
            }

            $this->Flash->error('La demande n’a pas pu être envoyée.');
        }

        $senders = $this->Friendships->Senders
            ->find('list')
            ->all();

        $this->set(compact('friendship', 'senders', 'receiverId'));
    }

    public function index()
{
    $friendships = $this->Friendships->find()
        ->contain(['Senders', 'Receivers'])
        ->all();

    $this->set(compact('friendships'));
}

public function accept($id = null)
{
    $this->request->allowMethod(['post']);

    $friendship = $this->Friendships->get($id);

    $friendship->status = 'accepted';

    if ($this->Friendships->save($friendship)) {
        $this->Flash->success('La demande d’ami a été acceptée.');
    } else {
        $this->Flash->error('La demande n’a pas pu être acceptée.');
    }

    return $this->redirect(['action' => 'index']);
}

public function refuse($id = null)
{
    $this->request->allowMethod(['post']);

    $friendship = $this->Friendships->get($id);

    $friendship->status = 'refused';

    if ($this->Friendships->save($friendship)) {
        $this->Flash->success('La demande d’ami a été refusée.');
    } else {
        $this->Flash->error('La demande n’a pas pu être refusée.');
    }

    return $this->redirect(['action' => 'index']);
}


public function delete($id = null)
{
    $this->request->allowMethod(['post']);

    $friendship = $this->Friendships->get($id);

    if ($this->Friendships->delete($friendship)) {
        $this->Flash->success('La demande d’ami a été supprimée.');
    } else {
        $this->Flash->error('La demande d’ami n’a pas pu être supprimée.');
    }

    return $this->redirect(['action' => 'index']);
}


}