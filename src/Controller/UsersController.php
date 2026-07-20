<?php

declare(strict_types=1);

namespace App\Controller;

class UsersController extends AppController
{
    


    public function index()
{
    $users = $this->Users->find()->all();

    $this->set(compact('users'));
}



    public function add()
    {
        $user = $this->Users->newEmptyEntity();

        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity(
                $user,
                $this->request->getData()
            );

            if ($this->Users->save($user)) {
                $this->Flash->success('Le compte a bien été créé.');

                return $this->redirect(['action' => 'add']);
            }

            $this->Flash->error('Le compte n’a pas pu être créé.');
        }

        $this->set(compact('user'));
    }
}