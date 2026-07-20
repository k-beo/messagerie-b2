<h1>Liste des messages</h1>

<p>
    <?= $this->Html->link(
        'Envoyer un message',
        ['action' => 'add']
    ) ?>
</p>

<p>
    <?= $this->Html->link(
        'Voir les confirmations de lecture',
        [
            'controller' => 'MessageReads',
            'action' => 'index',
        ]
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
            <th>Expéditeur</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($messages as $message): ?>
            <tr>
                <td><?= $message->id ?></td>

                <td>
                    <?= h($message->conversation->name) ?>
                </td>

                <td>
                    <?= h($message->sender->username) ?>
                </td>

                <td>
                    <?= h($message->content) ?>
                </td>

                <td>
                    <?= h($message->created) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>