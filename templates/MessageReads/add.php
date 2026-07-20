<h1>Marquer un message comme lu</h1>

<p>
    <?= $this->Html->link(
        'Voir les confirmations de lecture',
        ['action' => 'index']
    ) ?>
</p>

<?= $this->Form->create($messageRead) ?>

<?= $this->Form->control('message_id', [
    'label' => 'Message',
    'options' => $messages,
    'empty' => 'Choisir un message',
]) ?>

<?= $this->Form->control('user_id', [
    'label' => 'Utilisateur qui a lu le message',
    'options' => $users,
    'empty' => 'Choisir un utilisateur',
]) ?>

<?= $this->Form->button('Marquer comme lu') ?>

<?= $this->Form->end() ?>