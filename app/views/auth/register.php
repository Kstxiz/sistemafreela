<?php
$pageTitle = 'Cadastro';
$bodyClass = 'auth-register';
$styles = ['css/auth.css'];
ob_start();
?>

<div class="cadastro-box">

<h2>Criar conta</h2>

<?php if($mensagem != ""): ?>

<p class="<?php echo $sucesso ? 'sucesso' : 'erro'; ?>">
<?php echo e($mensagem); ?>
</p>

<?php if($sucesso): ?>

<a href="<?php echo url('/login'); ?>">
<button class="btn">Fazer login</button>
</a>

<?php endif; ?>

<br><br>

<?php endif; ?>

<?php if(!$sucesso): ?>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="senha" placeholder="Senha" required>

<select name="tipo_usuario" required>
<option value="">Selecione o tipo de usuário</option>
<option value="buscador">Buscador de serviço</option>
<option value="prestador">Prestador de serviço</option>
</select>

<input type="text" name="telefone" placeholder="Telefone" required>

<input type="text" name="cep" placeholder="CEP" required>

<input type="text" name="trabalho" placeholder="Profissão / Serviço" required>

<button type="submit" class="btn">Cadastrar</button>

</form>

<?php endif; ?>

<br>

<a href="<?php echo url('/home'); ?>">
<button class="btn-voltar">Voltar ao início</button>
</a>

</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

