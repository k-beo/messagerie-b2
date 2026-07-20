<h1>Participants des conversations</h1>

<p>
    <?= $this->Html->link(
        'Ajouter un participant',
        ['action' => 'add']
    ) ?>
</p>

<p>
    <?= $this->Html->link(
        'Retour aux conversations',
        [
            'controller' => 'Conversations',
            'action' => 'index',
        ]
    ) ?>
</p>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>ID</th>
            <th>Conversation</th>
            <th>Utilisateur</th>
            <th>Date d’ajout</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($conversationUsers as $conversationUser): ?>
            <tr>
                <td><?= $conversationUser->id ?></td>

                <td>
                    <?= h($conversationUser->conversation->name) ?>
                </td>

                <td>
                    <?= h($conversationUser->user->username) ?>
                </td>

                <td>
                    <?= h($conversationUser->joined_at) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>