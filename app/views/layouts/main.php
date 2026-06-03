<!DOCTYPE html>
<html lang="<?php echo e($pageLang ?? 'pt-br'); ?>">
<head>
<meta charset="UTF-8">
<title><?php echo e($pageTitle ?? 'Sistema Freela'); ?></title>
<link rel="stylesheet" href="<?php echo asset('css/app.css'); ?>">
<?php foreach (($styles ?? []) as $style): ?>
<link rel="stylesheet" href="<?php echo asset($style); ?>">
<?php endforeach; ?>
</head>
<body<?php echo !empty($bodyClass) ? ' class="' . e($bodyClass) . '"' : ''; ?>>

<?php echo $content ?? ''; ?>

<?php foreach (($scripts ?? []) as $script): ?>
<script src="<?php echo asset($script); ?>" defer></script>
<?php endforeach; ?>
<?php if (!empty($inlineScript)): ?>
<script>
<?php echo $inlineScript; ?>
</script>
<?php endif; ?>
</body>
</html>
