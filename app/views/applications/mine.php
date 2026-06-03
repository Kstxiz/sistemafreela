<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Minhas Candidaturas</title>
<link rel="stylesheet" href="<?php echo asset('css/candidaturas.css'); ?>">
</head>
<body class="minhas-candidaturas-page">

<div class="container">
<h2>Minhas Candidaturas</h2>

<?php if(count($candidaturas) > 0): ?>
    <div class="candidaturas-grid">
    <?php foreach($candidaturas as $row): ?>

        <?php
        $status = strtolower(trim($row['status']));
        $status_class = "";
        if(in_array($status, ["aguardando", "aguardando_inicio"], true)) $status_class = "status-aguardando";
        elseif(in_array($status, ["em_andamento", "finalizado"], true)) $status_class = "status-aceito";
        elseif(in_array($status, ["recusado", "recusado_manual", "expirado_buscador", "expirado_prestador", "cancelado_buscador", "cancelado_prestador"], true)) $status_class = "status-recusado";
        ?>

        <div class="card-candidatura">
            <h3><?php echo e($row['titulo']); ?></h3>
            <p><b>Prestador / Empresa:</b> <?php echo e($row['prestador_nome']); ?></p>
            <p><b>Cidade / UF:</b> <?php echo e($row['cidade']); ?> / <?php echo e($row['uf']); ?></p>
            <p><b>Modalidade:</b> <?php echo e(modalidadeLabel($row['modalidade'])); ?></p>
            <p class="status <?php echo e($status_class); ?>">Status: <?php echo e(candidaturaStatusLabel($status)); ?></p>
            <?php if(!empty($row['prazo_timer'])): ?>
                <p><b>Tempo restante:</b> <span class="contador" data-tempo="<?php echo e($row['prazo_timer']); ?>"></span></p>
            <?php endif; ?>

            <div class="card-botoes-candidatura">
                <?php if(in_array($status, ["aguardando_inicio", "em_andamento", "finalizado"], true)): ?>
                    <a href="<?php echo url('/perfil?id='); ?><?php echo (int) $row['prestador_id']; ?>">
                        <button class="btn-perfil-candidatura">Ver perfil do prestador</button>
                    </a>
                <?php endif; ?>
                <?php if($status == "aguardando_inicio"): ?>
                    <a href="<?php echo url('/candidaturas/iniciar?id='); ?><?php echo (int) $row['id']; ?>">
                        <button class="btn-perfil-candidatura">Iniciar trabalho</button>
                    </a>
                <?php endif; ?>
                <?php if($status == "em_andamento"): ?>
                    <a href="<?php echo url('/candidaturas/cancelar?id='); ?><?php echo (int) $row['id']; ?>">
                        <button class="btn-ver-servico-candidatura">Cancelar</button>
                    </a>
                <?php endif; ?>
                <?php if(!empty($row['can_evaluate'])): ?>
                    <a href="<?php echo url('/avaliacoes?candidatura_id='); ?><?php echo (int) $row['id']; ?>">
                        <button class="btn-perfil-candidatura">Avaliar</button>
                    </a>
                <?php endif; ?>
                    <a href="<?php echo url('/vagas/detalhes?id='); ?><?php echo (int) $row['servico_id']; ?>">
                        <button class="btn-ver-servico-candidatura">Ver detalhes da vaga</button>
                    </a>
            </div>
        </div>

    <?php endforeach; ?>
    </div>
<?php else: ?>
    <p class="sem-vagas">Você ainda não se candidatou a nenhuma vaga.</p>
<?php endif; ?>

<a href="<?php echo url('/home'); ?>">
    <button class="btn-voltar-candidatura">Voltar ao início</button>
</a>
</div>

<script src="<?php echo asset('js/script.js'); ?>" defer></script>
</body>
</html>

