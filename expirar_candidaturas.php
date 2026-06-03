<?php

require_once __DIR__ . '/app/core/bootstrap.php';

(new Application())->expireOpenDeadlines();

echo 'Candidaturas expiradas verificadas.';
