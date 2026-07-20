<h1>Envoyer une demande d’ami</h1>

<?= $this->Form->create($friendship) ?>

<?= $this->Form->control('sender_id', [
    'label' => 'Utilisateur qui envoie la demande',
    'options' => $senders,
]) ?>

<p>
    Utilisateur destinataire : <?= h($receiverId) ?>
</p>

<?= $this->Form->button('Envoyer la demande') ?>

<?= $this->Form->end() ?>