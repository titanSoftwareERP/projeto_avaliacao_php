<?php

require_once __DIR__ . '/../models/Service.php';

class ExcluirServicoController
{
    private Service $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new Service();
    }

    public function handle(): void
    {
        //exclusão só pode ser feita via POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: dashboard.php');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['erro'] = 'Serviço inválido.';
            header('Location: dashboard.php');
            exit;
        }

        try {
            $sucesso = $this->serviceModel->excluir($id);

            if (!$sucesso) {
                $_SESSION['erro'] = 'Serviço não encontrado.';
                header('Location: dashboard.php');
                exit;
            }
        } catch (PDOException $e) {
            $_SESSION['erro'] = 'Ocorreu um erro ao excluir o serviço.';
            header('Location: dashboard.php');
            exit;
        }

        $_SESSION['sucesso'] = 'Serviço excluído com sucesso.';
        header('Location: dashboard.php');
        exit;
    }
}