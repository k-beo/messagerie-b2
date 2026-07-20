<h1>Ajouter un participant</h1>

<p>
    <?= $this->Html->link(
        'Voir les participants',
        ['action' => 'index']
    ) ?>
</p>

<?= $this->Form->create($conversationUser) ?>

<?= $this->Form->control('conversation_id', [
    'label' => 'Conversation',
    'options' => $conversations,
    'empty' => 'Choisir une conversation',
]) ?>

<?= $this->Form->control('user_id', [
    'label' => 'Utilisateur',
    'options' => $users,
    'empty' => 'Choisir un utilisateur',
]) ?>

<?= $this->Form->button('Ajouter le participant') ?>

<?= $this->Form->end() ?>