<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar servico</title>
<link rel="stylesheet" href="<?php echo asset('css/criar_servico.css'); ?>">
</head>
<body>

<div class="cadastro-box">

<h2>Editar servico</h2>

<?php if($mensagem != ""): ?>
<div class="mensagem sucesso"><?php echo e($mensagem); ?></div>
<?php endif; ?>

<form method="POST">

    <label for="titulo">Titulo do servico</label>
    <input type="text" id="titulo" name="titulo" placeholder="Titulo do servico" value="<?php echo e($servico['titulo']); ?>" required>

    <label for="categoria">Area / categoria</label>
    <input type="text" id="categoria" name="categoria" placeholder="Area (Tecnologia, Odonto...)" value="<?php echo e($servico['categoria']); ?>" required>

    <label for="modalidade">Modalidade</label>
    <select id="modalidade" name="modalidade" required>
        <option value="Presencial" <?php if($servico['modalidade']=="Presencial") echo "selected"; ?>>Presencial</option>
        <option value="Remoto" <?php if($servico['modalidade']=="Remoto") echo "selected"; ?>>Remoto</option>
        <option value="Híbrido" <?php if(modalidadeLabel($servico['modalidade'])=="Híbrido") echo "selected"; ?>>Hibrido</option>
    </select>

    <label for="preco">Preco</label>
    <input type="text" id="preco" name="preco" placeholder="Preco ou 'A combinar'" value="<?php echo e($servico['preco']); ?>">

    <label for="cidade">Cidade</label>
    <input type="text" id="cidade" name="cidade" placeholder="Cidade" value="<?php echo e($servico['cidade']); ?>">

    <label for="uf">UF</label>
    <input type="text" id="uf" name="uf" placeholder="UF" value="<?php echo e($servico['uf']); ?>">

    <label for="prazo_inicio_horas">Prazo para o buscador iniciar apos aceite (horas)</label>
    <input type="number" id="prazo_inicio_horas" name="prazo_inicio_horas" min="1" value="<?php echo e((string) ($servico['prazo_inicio_horas'] ?? 24)); ?>" required>

    <label for="prazo_finalizacao_horas">Prazo para finalizar apos inicio (horas)</label>
    <input type="number" id="prazo_finalizacao_horas" name="prazo_finalizacao_horas" min="1" value="<?php echo e((string) ($servico['prazo_finalizacao_horas'] ?? 72)); ?>" required>

    <label for="descricao">Descricao do servico</label>
    <textarea id="descricao" name="descricao" placeholder="Descricao do servico"><?php echo e($servico['descricao']); ?></textarea>

    <button class="btn" type="submit">Salvar alteracoes</button>

</form>

<br>

<a href="<?php echo url('/vagas/minhas'); ?>">
    <button class="btn-voltar">Voltar</button>
</a>

</div>

</body>
</html>
