<?php
$pageTitle = $servico['titulo'];
$styles = ['css/servico.css'];
$scripts = ['js/script.js'];
ob_start();
?>

<div class="servico-container">

<div class="servico-card">

<h1><?php echo e($servico['titulo']); ?></h1>

<p><b>Categoria:</b> <?php echo e($servico['categoria']); ?></p>
<p><b>Modalidade:</b> <?php echo e(modalidadeLabel($servico['modalidade'])); ?></p>
<p><b>Preço:</b> <?php echo e($servico['preco']); ?></p>
<p><b>Cidade:</b> <?php echo e($servico['cidade']); ?> / <?php echo e($servico['uf']); ?></p>
<p><b>Prestador / Empresa:</b> <?php echo e($servico['nome'] ?: $servico['email']); ?></p>

<p><b>Descrição:</b></p>
<p class="servico-descricao"><?php echo e($servico['descricao']); ?></p>

<div class="servico-botoes">

<?php if(!isset($_SESSION['usuario_id'])): ?>
    <p style="color: #facc15; font-weight:bold;">Faça login para se candidatar a esta vaga.</p>
<?php elseif($_SESSION['tipo_usuario']=="buscador"): ?>

    <?php if($candidatura_status == ""): ?>
        <a href="<?php echo url('/candidaturas/criar?servico_id='); ?><?php echo (int) $servico['id']; ?>">
            <button>Candidatar-se</button>
        </a>
    <?php elseif($candidatura_status == "aguardando"): ?>
        <p>Aguardando resposta do prestador</p>
    <?php elseif($candidatura_status == "aceito"): ?>
        <p>Candidatura aceita</p>
        <a href="<?php echo url('/perfil?id='); ?><?php echo (int) $servico['usuario_id']; ?>">
            <button>Ver perfil do prestador</button>
        </a>
    <?php elseif(in_array($candidatura_status, ["recusado", "recusado_manual"], true)): ?>
        <p>Candidatura recusada</p>
    <?php elseif($candidatura_status == "aguardando_inicio"): ?>
        <p>A candidatura foi aceita. Inicie dentro do prazo.</p>
        <?php if(!empty($candidatura['prazo_inicio'])): ?>
            <p><b>Tempo restante:</b> <span class="contador" data-tempo="<?php echo e($candidatura['prazo_inicio']); ?>"></span></p>
        <?php endif; ?>
        <a href="<?php echo url('/candidaturas/iniciar?id='); ?><?php echo (int) $candidatura['id']; ?>">
            <button>Iniciar trabalho</button>
        </a>
    <?php elseif($candidatura_status == "em_andamento"): ?>
        <p>Trabalho em andamento</p>
        <?php $prazo_final = $candidatura['prazo_finalizacao'] ?? $candidatura['prazo_conclusao'] ?? ''; ?>
        <?php if(!empty($prazo_final)): ?>
            <p><b>Tempo restante:</b> <span class="contador" data-tempo="<?php echo e($prazo_final); ?>"></span></p>
        <?php endif; ?>
        <a href="<?php echo url('/candidaturas/cancelar?id='); ?><?php echo (int) $candidatura['id']; ?>">
            <button>Cancelar trabalho</button>
        </a>
    <?php elseif($candidatura_status == "finalizado"): ?>
        <p>Trabalho finalizado</p>
        <?php if($can_evaluate): ?>
            <a href="<?php echo url('/avaliacoes?candidatura_id='); ?><?php echo (int) $candidatura['id']; ?>">
                <button>Avaliar</button>
            </a>
        <?php endif; ?>
    <?php elseif($candidatura_status != ""): ?>
        <p><?php echo e(candidaturaStatusLabel($candidatura_status)); ?></p>
        <?php if($can_evaluate): ?>
            <a href="<?php echo url('/avaliacoes?candidatura_id='); ?><?php echo (int) $candidatura['id']; ?>">
                <button>Avaliar</button>
            </a>
        <?php endif; ?>
    <?php endif; ?>

<?php endif; ?>

<a href="<?php echo url('/home'); ?>">
    <button>Voltar</button>
</a>

</div>
</div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

