<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Avaliar candidatura</title>
<link rel="stylesheet" href="<?php echo asset('css/candidaturas.css'); ?>">
</head>
<body>
<div class="container">
    <h2>Avaliar candidatura</h2>

    <?php if($mensagem !== ''): ?>
        <p><?php echo e($mensagem); ?></p>
    <?php endif; ?>

    <?php if($mensagem !== 'Avaliacao registrada com sucesso.'): ?>
        <form method="POST">
            <input type="hidden" name="candidatura_id" value="<?php echo (int) $candidatura['id']; ?>">

            <p>
                <label for="nota"><b>Nota</b></label><br>
                <select name="nota" id="nota" required>
                    <option value="">Selecione</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
            </p>

            <p>
                <label for="comentario"><b>Comentario</b></label><br>
                <textarea name="comentario" id="comentario" rows="5" required></textarea>
            </p>

            <button class="btn-voltar" type="submit">Enviar avaliacao</button>
        </form>
    <?php endif; ?>

    <a href="<?php echo url('/home'); ?>"><button class="btn-voltar">Voltar</button></a>
</div>
</body>
</html>
