<?php

class EvaluationController
{
    private Application $applications;

    public function __construct()
    {
        $this->applications = new Application();
    }

    public function form(): void
    {
        requireLogin();

        $candidaturaId = (int) ($_GET['candidatura_id'] ?? $_POST['candidatura_id'] ?? 0);
        $candidatura = $this->applications->findWithService($candidaturaId);

        if (!$candidatura || !$this->applications->canEvaluate($candidatura, currentUserId(), currentUserType() ?? '')) {
            http_response_code(403);
            echo 'Avaliacao nao disponivel para esta candidatura.';
            return;
        }

        $mensagem = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nota = max(1, min(5, (int) ($_POST['nota'] ?? 0)));
            $comentario = trim($_POST['comentario'] ?? '');

            if ($nota > 0 && $comentario !== '') {
                $ok = $this->applications->createEvaluation($candidaturaId, currentUserId(), $nota, $comentario);
                $mensagem = $ok ? 'Avaliacao registrada com sucesso.' : 'Erro ao registrar avaliacao.';

                if ($ok) {
                    view('evaluations/form', compact('candidatura', 'mensagem'));
                    return;
                }
            } else {
                $mensagem = 'Informe nota e comentario.';
            }
        }

        view('evaluations/form', compact('candidatura', 'mensagem'));
    }
}
