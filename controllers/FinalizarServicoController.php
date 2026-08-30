<?php

require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../services/EmailService.php';

class FinalizarServicoController
{
    private Service $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new Service();
    }

    public function handle(): void
    {
        //finalização altera dados, então só aceito POST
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
            $servico = $this->serviceModel->buscarPorId($id);

            if (!$servico) {
                $_SESSION['erro'] = 'Serviço não encontrado.';
                header('Location: dashboard.php');
                exit;
            }

            $sucesso = $this->serviceModel->finalizar($id);

            if (!$sucesso) {
                $_SESSION['erro'] = 'Não foi possível finalizar o serviço.';
                header('Location: dashboard.php');
                exit;
            }
        } catch (PDOException $e) {
            $_SESSION['erro'] = 'Ocorreu um erro ao finalizar o serviço.';
            header('Location: dashboard.php');
            exit;
        }

        //o serviço já foi finalizado, falha no email não desfaz nada
        $emailEnviado = EmailService::enviarFinalizacao(
            $servico['user_email'],
            $servico['description']
        );

        if (!$emailEnviado) {
            $_SESSION['sucesso'] =
                'Serviço finalizado, mas não foi possível enviar o email.';
        } else {
            $_SESSION['sucesso'] =
                'Serviço finalizado com sucesso.';
        }

        header('Location: dashboard.php');
        exit;
    }
}