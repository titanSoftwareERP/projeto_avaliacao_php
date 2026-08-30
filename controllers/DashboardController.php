<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Service.php';
class DashboardController
{

    private User $userModel;
    private Service $serviceModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->serviceModel = new Service();
    }

    public function handle(): void
    {
        $this->mostrarDashboard();
    }

    private function mostrarDashboard(): void
    {
        $idUser = (int) $_SESSION['id_user'];

        $ultimosServicos = $this->serviceModel->buscarUltimosServicos(5);
        $servicosPendentes = $this->serviceModel->buscarPendentes($idUser, 5);
        $totalServicos = $this->serviceModel->calcularTotalPorUsuario($idUser);

        //filtros opcionais da listagem principal
        $filtros = [
            'descricao' => $_GET['descricao'] ?? '',
            'status' => $_GET['status'] ?? '',
            'usuario' => $_GET['usuario'] ?? '',
            'data_inicio' => $_GET['data_inicio'] ?? '',
            'data_fim' => $_GET['data_fim'] ?? '',
        ];

        $servicos = $this->serviceModel->buscarServicos($filtros);

        require __DIR__ . '/../views/dashboard.php';
    }

}