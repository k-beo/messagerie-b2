<h1>Liste des utilisateurs</h1>
 
<p>
<?= $this->Html->link('Créer un utilisateur', ['action' => 'add']) ?>
</p>
 
<br><br>

<?= $this->Html->link(
    'Voir les demandes d\'amis',
    [
        'controller' => 'Friendships',
        'action' => 'index'
    ]
) ?>

<table>
<thead>
<tr>
<th>ID</th>
<th>Nom d’utilisateur</th>
<th>Email</th>
<th>Action</th>
</tr>
</thead>
 
    <tbody>
<?php foreach ($users as $user): ?>
<tr>
<td><?= $user->id ?></td>
<td><?= h($user->username) ?></td>
<td><?= h($user->email) ?></td>
<td>
<?= $this->Html->link(

                         'Ajouter comme ami',

                         [

                             'controller' => 'Friendships',

                             'action' => 'add',

                             $user->id

                         ]

                     ) ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>