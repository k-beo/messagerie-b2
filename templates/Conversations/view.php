<h1><?= h($conversation->name) ?></h1>

<p>
    <strong>Type :</strong> <?= h($conversation->type) ?>
</p>

<p>
    <?= $this->Html->link(
        'Retour aux conversations',
        ['action' => 'index']
    ) ?>
</p>

<hr>

<h2>Participants</h2>

<?php if (!empty($conversation->conversation_users)): ?>

    <ul>
        <?php foreach ($conversation->conversation_users as $conversationUser): ?>
            <li>
                <?= h($conversationUser->user->username) ?>
            </li>
        <?php endforeach; ?>
    </ul>

<?php else: ?>

    <p>Aucun participant dans cette conversation.</p>

<?php endif; ?>

<p>
    <?= $this->Html->link(
        'Ajouter un participant',
        [
            'controller' => 'ConversationUsers',
            'action' => 'add',
            $conversation->id,
        ]
    ) ?>
</p>

<hr>

<h2>Messages</h2>

<?php if (!empty($conversation->messages)): ?>

<table border="1" cellpadding="8">

    <thead>
        <tr>
            <th>ExpÃ©diteur</th>
            <th>Message</th>
            <th>Date</th>
            <th>Lu par</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($conversation->messages as $message): ?>

        <tr>

            <td>
                <?= h($message->sender->username) ?>
            </td>

            <td>
                <?= h($message->content) ?>
            </td>

            <td>
                <?= h($message->created) ?>
            </td>

            <td>

                <?php if (!empty($message->message_reads)): ?>

                    <?php foreach ($message->message_reads as $messageRead): ?>

                        <div>

                            <?= h($messageRead->user->username) ?>

                            <br>

                            <small>
                                <?= h($messageRead->read_at) ?>
                            </small>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    Non lu

                <?php endif; ?>

            </td>

            <td>

                <?= $this->Html->link(
                    'Marquer comme lu',
                    [
                        'controller' => 'MessageReads',
                        'action' => 'add',
                        $message->id,
                    ]
                ) ?>

                |

                <?= $this->Form->postLink(
                    'Supprimer',
                    [
                        'controller' => 'Messages',
                        'action' => 'delete',
                        $message->id,
                    ],
                    [
                        'confirm' => 'Voulez-vous vraiment supprimer ce message ?',
                    ]
                ) ?>

            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>

</table>

<?php else: ?>

<p>Aucun message dans cette conversation.</p>

<?php endif; ?>

<p>

    <?= $this->Html->link(
        'Envoyer un message',
        [
            'controller' => 'Messages',
            'action' => 'add',
            $conversation->id,
        ]
    ) ?>

</p>