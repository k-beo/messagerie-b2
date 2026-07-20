<h1>Envoyer un message</h1>

<p>
    <?= $this->Html->link(
        'Voir les messages',
        ['action' => 'index']
    ) ?>
</p>

<?= $this->Form->create($message) ?>

<?= $this->Form->control('conversation_id', [
    'label' => 'Conversation',
    'options' => $conversations,
    'empty' => 'Choisir une conversation',
]) ?>

<?= $this->Form->control('sender_id', [
    'label' => 'Expéditeur',
    'options' => $senders,
    'empty' => 'Choisir un utilisateur',
]) ?>

<?= $this->Form->control('content', [
    'label' => 'Message',
    'type' => 'textarea',
]) ?>

<?= $this->Form->button('Envoyer le message') ?>

<?= $this->Form->end() ?>