<?php

require_once __DIR__ . '/../models/Service.php';

class CadastroServicoController
{
    private Service $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new Service();
    }

    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->cadastrar();
        } else {
            $this->mostrarFormulario();
        }
    }

    private function mostrarFormulario(): void
    {
        require __DIR__ . '/../views/cadastro_servico.php';
    }

    private function cadastrar(): void
    {
        $descricao = trim($_POST['descricao'] ?? '');
        $preco = str_replace(',', '.', trim($_POST['preco'] ?? ''));

        if ($descricao === '' || $preco === '') {
            $_SESSION['erro'] = 'Preencha todos os campos.';
            header('Location: dashboard.php');
            exit;
        }

        if (!is_numeric($preco) || (float) $preco <= 0) {
            $_SESSION['erro'] = 'Informe um valor válido.';
            header('Location: dashboard.php');
            exit;
        }

        //o usuário do serviço vem da sessão, não do formulário (mais confiavel)
        $idUser = (int) $_SESSION['id_user'];

        try {
            $sucesso = $this->serviceModel->criarServico(
                $descricao,
                (float) $preco,
                $idUser
            );

            if (!$sucesso) {
                $_SESSION['erro'] = 'Não foi possível cadastrar o serviço.';
                header('Location: dashboard.php');
                exit;
            }
        } catch (PDOException $e) {
            $_SESSION['erro'] = 'Ocorreu um erro ao cadastrar o serviço.';
            header('Location: dashboard.php');
            exit;
        }

        $_SESSION['sucesso'] = 'Serviço cadastrado com sucesso.';
        header('Location: dashboard.php');
        exit;
    }
}