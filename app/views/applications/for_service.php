<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Candidaturas</title>
<link rel="stylesheet" href="<?php echo asset('css/candidaturas.css'); ?>">
</head>
<body>

<div class="container">

<h2>Candidaturas para este serviço</h2>

<?php if(count($candidaturas) > 0): ?>
    <?php foreach($candidaturas as $c): ?>

    <?php
        $status = strtolower(trim($c['status']));
        $status_class = "";
        if(in_array($status, ["aguardando", "aguardando_inicio"], true)) $status_class = "status-aguardando";
        elseif(in_array($status, ["em_andamento", "finalizado"], true)) $status_class = "status-aceito";
        elseif(in_array($status, ["recusado", "recusado_manual", "expirado_buscador", "expirado_prestador", "cancelado_buscador", "cancelado_prestador"], true)) $status_class = "status-recusado";
    ?>

    <div class="candidatura-card">
        <p><b>Nome:</b> <?php echo e($c['nome']); ?></p>
        <p><b>Email:</b> <?php echo e($c['email']); ?></p>
        <p><b>Quem sou:</b> <?php echo e($c['quem_sou'] ?? '-'); ?></p>
        <p><b>Cidade:</b> <?php echo e($c['cidade'] ?? '-'); ?></p>
        <p><b>Valor por hora (R$):</b> <?php echo e($c['valor_hora'] ?? '-'); ?> | <b>Salário CLT (R$):</b> <?php echo e($c['salario'] ?? '-'); ?></p>
        <p class="candidatura-status <?php echo e($status_class); ?>">Status: <?php echo e(candidaturaStatusLabel($status)); ?></p>
        <?php if(!empty($c['prazo_timer'])): ?>
            <p><b>Tempo restante:</b> <span class="contador" data-tempo="<?php echo e($c['prazo_timer']); ?>"></span></p>
        <?php endif; ?>

        <div class="botoes-candidatura">
            <?php if($status == "aguardando"): ?>
                <a href="<?php echo url('/candidaturas/aceitar?id='); ?><?php echo (int) $c['id']; ?>"><button class="btn-aceitar">Aceitar</button></a>
                <a href="<?php echo url('/candidaturas/recusar?id='); ?><?php echo (int) $c['id']; ?>"><button class="btn-recusar">Recusar</button></a>
            <?php endif; ?>
            <?php if($status == "em_andamento"): ?>
                <a href="<?php echo url('/candidaturas/finalizar?id='); ?><?php echo (int) $c['id']; ?>"><button class="btn-aceitar">Finalizar</button></a>
                <a href="<?php echo url('/candidaturas/cancelar?id='); ?><?php echo (int) $c['id']; ?>"><button class="btn-recusar">Cancelar</button></a>
            <?php endif; ?>
            <?php if(!empty($c['can_evaluate'])): ?>
                <a href="<?php echo url('/avaliacoes?candidatura_id='); ?><?php echo (int) $c['id']; ?>"><button class="btn-aceitar">Avaliar</button></a>
            <?php endif; ?>
            <a href="<?php echo url('/perfil?id='); ?><?php echo (int) $c['buscador_id']; ?>"><button class="btn-perfil-candidato">Ver perfil</button></a>
        </div>
    </div>

    <?php endforeach; ?>
<?php else: ?>
    <p class="sem-candidaturas">Nenhuma candidatura ainda.</p>
<?php endif; ?>

<a href="<?php echo url('/vagas/minhas'); ?>"><button class="btn-voltar">Voltar a Serviços</button></a>

</div>
<script src="<?php echo asset('js/script.js'); ?>" defer></script>
</body>
</html>

