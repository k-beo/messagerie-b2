<h1>Liste des demandes d'amis</h1>

<p>
    <?= $this->Html->link(
        'Retour aux utilisateurs',
        [
            'controller' => 'Users',
            'action' => 'index',
        ]
    ) ?>
</p>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>ID</th>
            <th>Expéditeur</th>
            <th>Destinataire</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($friendships as $friendship): ?>
            <tr>
                <td><?= $friendship->id ?></td>

                <td>
                    <?= h($friendship->sender->username) ?>
                </td>

                <td>
                    <?= h($friendship->receiver->username) ?>
                </td>

                <td>
                    <?= h($friendship->status) ?>
                </td>

                <td>
                    <?php if ($friendship->status === 'pending'): ?>

                        <?= $this->Form->postLink(
                            'Accepter',
                            [
                                'action' => 'accept',
                                $friendship->id,
                            ],
                            [
                                'confirm' => 'Voulez-vous accepter cette demande ?',
                            ]
                        ) ?>

                        |

                        <?= $this->Form->postLink(
                            'Refuser',
                            [
                                'action' => 'refuse',
                                $friendship->id,
                            ],
                            [
                                'confirm' => 'Voulez-vous refuser cette demande ?',
                            ]
                        ) ?>

                        |

                    <?php endif; ?>

                    <?= $this->Form->postLink(
                        'Supprimer',
                        [
                            'action' => 'delete',
                            $friendship->id,
                        ],
                        [
                            'confirm' => 'Voulez-vous vraiment supprimer cette demande ?',
                        ]
                    ) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>