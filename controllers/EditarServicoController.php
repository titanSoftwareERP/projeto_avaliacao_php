<?php

require_once __DIR__ . '/../models/Service.php';

class EditarServicoController
{
    private Service $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new Service();
    }

    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->atualizar();
        } else {
            $this->mostrarFormulario();
        }
    }

    private function mostrarFormulario(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['erro'] = 'Serviço inválido.';
            header('Location: dashboard.php');
            exit;
        }

        try {
            //busca novamente porque o serviço pode ter sido finalizado com o formulário aberto
            $servico = $this->serviceModel->buscarPorId($id);
        } catch (PDOException $e) {
            $_SESSION['erro'] = 'Ocorreu um erro ao buscar o serviço.';
            header('Location: dashboard.php');
            exit;
        }

        if (!$servico) {
            $_SESSION['erro'] = 'Serviço não encontrado.';
            header('Location: dashboard.php');
            exit;
        }

        //não permitir alterar preço depois da comissão calculada
        if (!empty($servico['finished_at'])) {
            $_SESSION['erro'] = 'Serviços finalizados não podem ser alterados.';
            header('Location: dashboard.php');
            exit;
        }

        require __DIR__ . '/../views/editar_servico.php';
    }

    private function atualizar(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $descricao = trim($_POST['descricao'] ?? '');
        $preco = str_replace(',', '.', trim($_POST['preco'] ?? ''));

        if ($id <= 0) {
            $_SESSION['erro'] = 'Serviço inválido.';
            header('Location: dashboard.php');
            exit;
        }

        if ($descricao === '' || $preco === '') {
            $_SESSION['erro'] = 'Preencha todos os campos.';
            header('Location: editar_servico.php?id=' . $id);
            exit;
        }

        if (!is_numeric($preco) || (float) $preco <= 0) {
            $_SESSION['erro'] = 'Informe um valor válido.';
            header('Location: editar_servico.php?id=' . $id);
            exit;
        }

        try {
            $servico = $this->serviceModel->buscarPorId($id);

            if (!$servico) {
                $_SESSION['erro'] = 'Serviço não encontrado.';
                header('Location: dashboard.php');
                exit;
            }

            if (!empty($servico['finished_at'])) {
                $_SESSION['erro'] = 'Serviços finalizados não podem ser alterados.';
                header('Location: dashboard.php');
                exit;
            }

            $sucesso = $this->serviceModel->atualizar(
                $id,
                $descricao,
                (float) $preco
            );

            if (!$sucesso) {
                $_SESSION['erro'] = 'Não foi possível alterar o serviço.';
                header('Location: editar_servico.php?id=' . $id);
                exit;
            }

        } catch (PDOException $e) {
            $_SESSION['erro'] = 'Ocorreu um erro ao alterar o serviço.';
            header('Location: dashboard.php');
            exit;
        }

        $_SESSION['sucesso'] = 'Serviço alterado com sucesso.';
        header('Location: dashboard.php');
        exit;
    }
}