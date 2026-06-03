<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Criar servico</title>
<link rel="stylesheet" href="<?php echo asset('css/criar_servico.css'); ?>">
</head>

<body>

<div class="cadastro-box">

<h2>Criar Servico</h2>

<?php if($mensagem != ""): ?>
<div class="mensagem <?php echo e($tipo_mensagem); ?>">
    <?php echo e($mensagem); ?>
</div>
<?php endif; ?>

<form method="POST">

    <label for="titulo">Titulo do servico</label>
    <input type="text" id="titulo" name="titulo" placeholder="Titulo do servico" required>

    <label for="categoria">Area / categoria</label>
    <input type="text" id="categoria" name="categoria" placeholder="Area (Tecnologia, Odonto...)" required>

    <label for="modalidade">Modalidade</label>
    <select id="modalidade" name="modalidade" required>
        <option value="">Modalidade</option>
        <option value="Presencial">Presencial</option>
        <option value="Remoto">Remoto</option>
        <option value="Híbrido">Hibrido</option>
    </select>

    <label for="preco">Preco</label>
    <input type="text" id="preco" name="preco" placeholder="Preco ou 'A combinar'">

    <label for="cidade">Cidade</label>
    <input type="text" id="cidade" name="cidade" placeholder="Cidade do servico" required>

    <label for="uf">UF</label>
    <input type="text" id="uf" name="uf" placeholder="UF (ex: SP, RJ)" maxlength="2" required>

    <label for="prazo_inicio_horas">Prazo para o buscador iniciar apos aceite (horas)</label>
    <input type="number" id="prazo_inicio_horas" name="prazo_inicio_horas" min="1" value="24" required>

    <label for="prazo_finalizacao_horas">Prazo para finalizar apos inicio (horas)</label>
    <input type="number" id="prazo_finalizacao_horas" name="prazo_finalizacao_horas" min="1" value="72" required>

    <label for="descricao">Descricao do servico</label>
    <textarea id="descricao" name="descricao" placeholder="Descricao do servico"></textarea>

    <button class="btn" type="submit">Publicar servico</button>

</form>

<br>

<a href="<?php echo url('/home'); ?>">
    <button class="btn-voltar">Voltar</button>
</a>

</div>

</body>
</html>
