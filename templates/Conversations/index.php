<h1>Liste des conversations</h1>

<p>
    <?= $this->Html->link(
        'Créer une conversation',
        ['action' => 'add']
    ) ?>
</p>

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
            <th>Nom</th>
            <th>Type</th>
            <th>Date de création</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($conversations as $conversation): ?>
            <tr>
                <td><?= $conversation->id ?></td>

                <td>
    <?= $this->Html->link(
        $conversation->name,
        [
            'action' => 'view',
            $conversation->id,
        ]
    ) ?>
</td>

                <td><?= h($conversation->type) ?></td>
<tr>
    <td><?= $conversation->id ?></td>

    <td>
        <?= $this->Html->link(
            $conversation->name,
            [
                'action' => 'view',
                $conversation->id,
            ]
        ) ?>
    </td>

    <td><?= h($conversation->type) ?></td>

    <td><?= h($conversation->created) ?></td>

    <td>

        <?= $this->Html->link(
            'Ouvrir',
            [
                'action' => 'view',
                $conversation->id,
            ]
        ) ?>

        |

        <?= $this->Form->postLink(
            'Supprimer',
            [
                'action' => 'delete',
                $conversation->id,
            ],
            [
                'confirm' => 'Voulez-vous vraiment supprimer cette conversation ?',
            ]
        ) ?>

    </td>

</tr>
                <td><?= h($conversation->created) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>