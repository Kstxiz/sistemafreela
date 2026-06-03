<?php

class ApplicationController
{
    private Application $applications;
    private Service $services;

    public function __construct()
    {
        $this->applications = new Application();
        $this->services = new Service();
    }

    public function create(): void
    {
        requireUserType('buscador');

        $servicoId = (int) ($_GET['servico_id'] ?? 0);
        $servico = $this->services->find($servicoId);

        if ($servico && (int) $servico['usuario_id'] !== currentUserId()) {
            $this->applications->create($servicoId, currentUserId());
        }

        redirect('/vagas/detalhes?id=' . $servicoId);
    }

    public function index(): void
    {
        $this->applications->expireOpenDeadlines();

        if (currentUserType() === 'prestador' && isset($_GET['servico_id'])) {
            $this->forService();
            return;
        }

        $this->mine();
    }

    public function forService(): void
    {
        requireUserType('prestador');

        $servico_id = (int) ($_GET['servico_id'] ?? 0);
        if (!$this->services->belongsTo($servico_id, currentUserId())) {
            http_response_code(403);
            echo 'Você não tem permissão para ver essas candidaturas.';
            return;
        }

        $candidaturas = $this->applications->forService($servico_id);
        foreach ($candidaturas as &$candidatura) {
            $candidatura['can_evaluate'] = $this->applications->canEvaluate($candidatura, currentUserId(), currentUserType() ?? '');
        }
        unset($candidatura);

        view('applications/for_service', compact('candidaturas'));
    }

    public function mine(): void
    {
        requireUserType('buscador');

        $candidaturas = $this->applications->byBuscador(currentUserId());
        foreach ($candidaturas as &$candidatura) {
            $candidatura['buscador_id'] = currentUserId();
            $candidatura['can_evaluate'] = $this->applications->canEvaluate($candidatura, currentUserId(), currentUserType() ?? '');
        }
        unset($candidatura);

        view('applications/mine', compact('candidaturas'));
    }

    public function accept(): void
    {
        requireUserType('prestador');
        $this->applications->expireOpenDeadlines();
        $this->applications->acceptIfOwner((int) ($_GET['id'] ?? 0), currentUserId());
        back('/vagas/minhas');
    }

    public function reject(): void
    {
        requireUserType('prestador');
        $this->applications->expireOpenDeadlines();
        $this->applications->rejectIfOwner((int) ($_GET['id'] ?? 0), currentUserId());
        back('/vagas/minhas');
    }

    public function start(): void
    {
        requireUserType('buscador');
        $this->applications->expireOpenDeadlines();
        $this->applications->startByBuscador((int) ($_GET['id'] ?? 0), currentUserId());
        back('/candidaturas');
    }

    public function finish(): void
    {
        requireUserType('prestador');
        $this->applications->expireOpenDeadlines();
        $this->applications->finishIfOwner((int) ($_GET['id'] ?? 0), currentUserId());
        back('/vagas/minhas');
    }

    public function cancel(): void
    {
        requireLogin();
        $this->applications->expireOpenDeadlines();

        if (currentUserType() === 'buscador') {
            $this->applications->cancelByBuscador((int) ($_GET['id'] ?? 0), currentUserId());
        } elseif (currentUserType() === 'prestador') {
            $this->applications->cancelByPrestador((int) ($_GET['id'] ?? 0), currentUserId());
        }

        back('/home');
    }

    public function expire(): void
    {
        $this->applications->expireOpenDeadlines();
        echo 'Candidaturas expiradas verificadas.';
    }
}
