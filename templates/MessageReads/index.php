<h1>Confirmations de lecture</h1>

<p>
    <?= $this->Html->link(
        'Marquer un message comme lu',
        ['action' => 'add']
    ) ?>
</p>

<p>
    <?= $this->Html->link(
        'Retour aux messages',
        [
            'controller' => 'Messages',
            'action' => 'index',
        ]
    ) ?>
</p>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>ID</th>
            <th>Conversation</th>
            <th>Message</th>
            <th>Expéditeur</th>
            <th>Lu par</th>
            <th>Date de lecture</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($messageReads as $messageRead): ?>
            <tr>
                <td><?= $messageRead->id ?></td>

                <td>
                    <?= h($messageRead->message->conversation->name) ?>
                </td>

                <td>
                    <?= h($messageRead->message->content) ?>
                </td>

                <td>
                    <?= h($messageRead->message->sender->username) ?>
                </td>

                <td>
                    <?= h($messageRead->user->username) ?>
                </td>

                <td>
                    <?= h($messageRead->read_at) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>