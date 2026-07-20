<h1>Créer une conversation</h1>

<p>
    <?= $this->Html->link(
        'Voir les conversations',
        ['action' => 'index']
    ) ?>
</p>

<?= $this->Form->create($conversation) ?>

<?= $this->Form->control('name', [
    'label' => 'Nom de la conversation',
]) ?>

<?= $this->Form->control('type', [
    'label' => 'Type de conversation',
    'type' => 'select',
    'options' => [
        'private' => 'Conversation privée',
        'group' => 'Conversation de groupe',
    ],
]) ?>

<?= $this->Form->button('Créer la conversation') ?>

<?= $this->Form->end() ?>