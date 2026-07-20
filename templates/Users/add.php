<h1>Créer un compte</h1>

<?= $this->Form->create($user) ?>

<?= $this->Form->control('username', [
    'label' => 'Nom d’utilisateur',
]) ?>

<?= $this->Form->control('email', [
    'label' => 'Adresse e-mail',
]) ?>

<?= $this->Form->control('password', [
    'label' => 'Mot de passe',
    'type' => 'password',
]) ?>

<?= $this->Form->button('Créer le compte') ?>

<?= $this->Form->end() ?>