<?php

class Application extends BaseModel
{
    private const ACTIVE_STATUSES = ['aguardando_inicio', 'em_andamento'];
    private const START_DEADLINE_HOURS = 24;
    private const FINISH_DEADLINE_HOURS = 72;

    public function statusForServiceAndUser(int $servicoId, int $buscadorId): string
    {
        $row = $this->fetchOne(
            'SELECT status FROM candidaturas WHERE servico_id = ? AND buscador_id = ?',
            'ii',
            [$servicoId, $buscadorId]
        );

        return $row['status'] ?? '';
    }

    public function findForServiceAndUser(int $servicoId, int $buscadorId): ?array
    {
        return $this->fetchOne(
            'SELECT c.*, s.usuario_id as prestador_id
             FROM candidaturas c
             JOIN servicos s ON c.servico_id = s.id
             WHERE c.servico_id = ? AND c.buscador_id = ?',
            'ii',
            [$servicoId, $buscadorId]
        );
    }

    public function create(int $servicoId, int $buscadorId): bool
    {
        if ($this->statusForServiceAndUser($servicoId, $buscadorId) !== '') {
            return true;
        }

        if ($this->hasActiveCandidate($servicoId) || $this->hasFinalizedCandidate($servicoId)) {
            return false;
        }

        return $this->execute(
            'INSERT INTO candidaturas (servico_id, buscador_id) VALUES (?, ?)',
            'ii',
            [$servicoId, $buscadorId]
        );
    }

    public function forService(int $servicoId): array
    {
        return $this->fetchAll(
            'SELECT c.id, c.status,
                    CASE
                        WHEN c.status = \'aguardando_inicio\' THEN c.prazo_inicio
                        WHEN c.status = \'em_andamento\' THEN COALESCE(c.prazo_finalizacao, c.prazo_conclusao)
                        ELSE NULL
                    END as prazo_timer,
                    s.usuario_id as prestador_id,
                    u.id as buscador_id, u.nome, u.email,
                    p.quem_sou, p.cidade, p.valor_hora, p.salario
             FROM candidaturas c
             JOIN servicos s ON c.servico_id = s.id
             JOIN usuarios u ON c.buscador_id = u.id
             LEFT JOIN perfil_buscador p ON p.usuario_id = u.id
             WHERE c.servico_id = ?
             ORDER BY c.data_candidatura DESC',
            'i',
            [$servicoId]
        );
    }

    public function byBuscador(int $buscadorId): array
    {
        return $this->fetchAll(
            'SELECT candidaturas.status,
                    CASE
                        WHEN candidaturas.status = \'aguardando_inicio\' THEN candidaturas.prazo_inicio
                        WHEN candidaturas.status = \'em_andamento\' THEN COALESCE(candidaturas.prazo_finalizacao, candidaturas.prazo_conclusao)
                        ELSE NULL
                    END as prazo_timer,
                    candidaturas.id,
                    servicos.id as servico_id,
                    servicos.titulo,
                    servicos.cidade,
                    servicos.uf,
                    servicos.modalidade,
                    usuarios.nome as prestador_nome,
                    usuarios.id as prestador_id
             FROM candidaturas
             JOIN servicos ON candidaturas.servico_id = servicos.id
             JOIN usuarios ON servicos.usuario_id = usuarios.id
             WHERE candidaturas.buscador_id = ?
             ORDER BY candidaturas.id DESC',
            'i',
            [$buscadorId]
        );
    }

    public function updateStatusIfOwner(int $candidaturaId, int $prestadorId, string $status): bool
    {
        return $this->execute(
            'UPDATE candidaturas c
             JOIN servicos s ON c.servico_id = s.id
             SET c.status = ?
             WHERE c.id = ? AND s.usuario_id = ?',
            'sii',
            [$status, $candidaturaId, $prestadorId]
        );
    }

    public function acceptIfOwner(int $candidaturaId, int $prestadorId): bool
    {
        $candidatura = $this->findWithService($candidaturaId);
        if (!$candidatura || (int) $candidatura['prestador_id'] !== $prestadorId || $candidatura['status'] !== 'aguardando') {
            return false;
        }

        if ($this->hasActiveCandidate((int) $candidatura['servico_id'])) {
            return false;
        }

        $ok = $this->execute(
            'UPDATE candidaturas
             SET status = \'aguardando_inicio\', prazo_inicio = DATE_ADD(NOW(), INTERVAL ? HOUR)
             WHERE id = ? AND status = \'aguardando\'',
            'ii',
            [$this->deadlineHours($candidatura['prazo_inicio_horas'] ?? null, self::START_DEADLINE_HOURS), $candidaturaId]
        );

        if ($ok) {
            $this->setServiceStatus((int) $candidatura['servico_id'], 'em_execucao');
        }

        return $ok;
    }

    public function rejectIfOwner(int $candidaturaId, int $prestadorId): bool
    {
        $candidatura = $this->findWithService($candidaturaId);
        if (!$candidatura || (int) $candidatura['prestador_id'] !== $prestadorId || $candidatura['status'] !== 'aguardando') {
            return false;
        }

        return $this->execute(
            'UPDATE candidaturas SET status = \'recusado_manual\', recusado_por = \'prestador\' WHERE id = ?',
            'i',
            [$candidaturaId]
        );
    }

    public function startByBuscador(int $candidaturaId, int $buscadorId): bool
    {
        $candidatura = $this->findWithService($candidaturaId);
        if (!$candidatura || (int) $candidatura['buscador_id'] !== $buscadorId || $candidatura['status'] !== 'aguardando_inicio') {
            return false;
        }

        if (!empty($candidatura['prazo_inicio']) && strtotime($candidatura['prazo_inicio']) < time()) {
            $this->expireOpenDeadlines();
            return false;
        }

        return $this->execute(
            'UPDATE candidaturas
             SET status = \'em_andamento\', data_inicio = NOW(), prazo_conclusao = DATE_ADD(NOW(), INTERVAL ? HOUR), prazo_finalizacao = DATE_ADD(NOW(), INTERVAL ? HOUR)
             WHERE id = ? AND status = \'aguardando_inicio\'',
            'iii',
            [
                $this->deadlineHours($candidatura['prazo_finalizacao_horas'] ?? null, self::FINISH_DEADLINE_HOURS),
                $this->deadlineHours($candidatura['prazo_finalizacao_horas'] ?? null, self::FINISH_DEADLINE_HOURS),
                $candidaturaId,
            ]
        );
    }

    public function finishIfOwner(int $candidaturaId, int $prestadorId): bool
    {
        $candidatura = $this->findWithService($candidaturaId);
        if (!$candidatura || (int) $candidatura['prestador_id'] !== $prestadorId || $candidatura['status'] !== 'em_andamento') {
            return false;
        }

        $prazo = $candidatura['prazo_finalizacao'] ?: $candidatura['prazo_conclusao'];
        if (!empty($prazo) && strtotime($prazo) < time()) {
            $this->expireOpenDeadlines();
            return false;
        }

        $ok = $this->execute(
            'UPDATE candidaturas SET status = \'finalizado\', data_conclusao = NOW(), finalizado_em = NOW() WHERE id = ?',
            'i',
            [$candidaturaId]
        );

        if ($ok) {
            $this->setServiceStatus((int) $candidatura['servico_id'], 'finalizado');
        }

        return $ok;
    }

    public function cancelByBuscador(int $candidaturaId, int $buscadorId): bool
    {
        return $this->cancel($candidaturaId, $buscadorId, 'buscador', 'cancelado_buscador');
    }

    public function cancelByPrestador(int $candidaturaId, int $prestadorId): bool
    {
        return $this->cancel($candidaturaId, $prestadorId, 'prestador', 'cancelado_prestador');
    }

    public function expireOpenDeadlines(): void
    {
        $this->execute(
            'UPDATE candidaturas
             SET status = \'expirado_buscador\', recusado_por = \'sistema\'
             WHERE status = \'aguardando_inicio\'
             AND prazo_inicio IS NOT NULL
             AND prazo_inicio < NOW()'
        );

        $this->execute(
            'UPDATE candidaturas
             SET status = \'expirado_prestador\', recusado_por = \'sistema\'
             WHERE status = \'em_andamento\'
             AND COALESCE(prazo_finalizacao, prazo_conclusao) IS NOT NULL
             AND COALESCE(prazo_finalizacao, prazo_conclusao) < NOW()'
        );

        $this->reopenServicesWithoutActiveOrFinalizedCandidate();
    }

    public function findWithService(int $candidaturaId): ?array
    {
        return $this->fetchOne(
            'SELECT c.*, s.usuario_id as prestador_id, s.prazo_inicio_horas, s.prazo_finalizacao_horas
             FROM candidaturas c
             JOIN servicos s ON c.servico_id = s.id
             WHERE c.id = ?',
            'i',
            [$candidaturaId]
        );
    }

    public function hasEvaluation(int $candidaturaId, int $avaliadorId): bool
    {
        return (bool) $this->fetchOne(
            'SELECT id FROM avaliacoes WHERE candidatura_id = ? AND avaliador_id = ?',
            'ii',
            [$candidaturaId, $avaliadorId]
        );
    }

    public function canEvaluate(array $candidatura, int $usuarioId, string $tipoUsuario): bool
    {
        if ($this->hasEvaluation((int) $candidatura['id'], $usuarioId)) {
            return false;
        }

        $status = $candidatura['status'];

        if ($tipoUsuario === 'buscador' && (int) $candidatura['buscador_id'] === $usuarioId) {
            return in_array($status, ['finalizado', 'cancelado_buscador', 'expirado_prestador'], true);
        }

        if ($tipoUsuario === 'prestador' && (int) $candidatura['prestador_id'] === $usuarioId) {
            return in_array($status, ['finalizado', 'expirado_buscador', 'cancelado_prestador'], true);
        }

        return false;
    }

    public function createEvaluation(int $candidaturaId, int $avaliadorId, int $nota, string $comentario): bool
    {
        $candidatura = $this->findWithService($candidaturaId);
        if (!$candidatura) {
            return false;
        }

        $avaliadoId = (int) $candidatura['buscador_id'] === $avaliadorId
            ? (int) $candidatura['prestador_id']
            : (int) $candidatura['buscador_id'];

        $ok = $this->execute(
            'INSERT INTO avaliacoes (avaliador_id, avaliado_id, nota, comentario, candidatura_id) VALUES (?, ?, ?, ?, ?)',
            'iiisi',
            [$avaliadorId, $avaliadoId, $nota, $comentario, $candidaturaId]
        );

        if ($ok) {
            $field = (int) $candidatura['buscador_id'] === $avaliadorId
                ? 'avaliacao_buscador_done'
                : 'avaliacao_prestador_done';

            $this->execute("UPDATE candidaturas SET {$field} = 1 WHERE id = ?", 'i', [$candidaturaId]);
        }

        return $ok;
    }

    private function hasActiveCandidate(int $servicoId): bool
    {
        return (bool) $this->fetchOne(
            'SELECT id FROM candidaturas WHERE servico_id = ? AND status IN (\'aguardando_inicio\', \'em_andamento\') LIMIT 1',
            'i',
            [$servicoId]
        );
    }

    private function hasFinalizedCandidate(int $servicoId): bool
    {
        return (bool) $this->fetchOne(
            'SELECT id FROM candidaturas WHERE servico_id = ? AND status = \'finalizado\' LIMIT 1',
            'i',
            [$servicoId]
        );
    }

    private function setServiceStatus(int $servicoId, string $status): bool
    {
        return $this->execute('UPDATE servicos SET status = ? WHERE id = ?', 'si', [$status, $servicoId]);
    }

    private function reopenServicesWithoutActiveOrFinalizedCandidate(): void
    {
        $this->execute(
            'UPDATE servicos s
             SET s.status = \'ativo\'
             WHERE s.status <> \'finalizado\'
             AND NOT EXISTS (
                 SELECT 1 FROM candidaturas c
                 WHERE c.servico_id = s.id
                 AND c.status IN (\'aguardando_inicio\', \'em_andamento\')
             )
             AND NOT EXISTS (
                 SELECT 1 FROM candidaturas c
                 WHERE c.servico_id = s.id
                 AND c.status = \'finalizado\'
             )'
        );
    }

    private function deadlineHours($value, int $default): int
    {
        $hours = (int) $value;
        return $hours > 0 ? $hours : $default;
    }

    private function cancel(int $candidaturaId, int $usuarioId, string $tipoUsuario, string $status): bool
    {
        $candidatura = $this->findWithService($candidaturaId);
        if (!$candidatura || $candidatura['status'] !== 'em_andamento') {
            return false;
        }

        if ($tipoUsuario === 'buscador' && (int) $candidatura['buscador_id'] !== $usuarioId) {
            return false;
        }

        if ($tipoUsuario === 'prestador' && (int) $candidatura['prestador_id'] !== $usuarioId) {
            return false;
        }

        $ok = $this->execute(
            'UPDATE candidaturas SET status = ?, recusado_por = ? WHERE id = ?',
            'ssi',
            [$status, $tipoUsuario, $candidaturaId]
        );

        if ($ok) {
            $this->reopenServicesWithoutActiveOrFinalizedCandidate();
        }

        return $ok;
    }
}
