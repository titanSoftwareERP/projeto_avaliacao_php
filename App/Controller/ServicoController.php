<?php
namespace App\Controller;

use App\Model\Servico;

final class ServicoController extends Controller {
    public static function cadastro(): void {
        parent::isProtected();

        if (parent::isPost()) {
            $description = trim($_POST['description'] ?? '');
            $price = $_POST['price'] ?? '';
            $id_service = !empty($_POST['id_service']) ? (int) $_POST['id_service'] : null;

            $model = new Servico();
            $model->id_service = $id_service;
            $model->user_id_user = $_SESSION['user']->id_user;

            // se veio id_service é edição
            if ($id_service !== null) {
                $existente = $model->getById($id_service);
                if ($existente === null || $existente->user_id_user != $_SESSION['user']->id_user) {
                    $model->setError('você não tem permissão para editar esse serviço');
                }
            }

            if ($description === '') {
                $model->setError('Preencha a descrição do serviço');
            }

            if ($price === '') {
                $model->setError('Preencha o valor do serviço');
            }

            // só tenta salvar se n acumulou nenhum erro de validação acima
            if (!str_contains($model->getErrors(), '<li>')) {
                try {
                    $model->description = $description;
                    $model->price = (float) $price;
                    $model->save();

                    $model->setSuccess('Serviço cadastrado com sucesso');
                } catch (\Exception $e) {
                    $model->setError('algo deu errado ao salvar o serviço');
                }
            }

            self::redirectComMsg($model);
        }

        $model = new Servico();
        if (!empty($_GET['id'])) {
            $model = $model->getById((int) $_GET['id']);

            if ($model === null || $model->user_id_user != $_SESSION['user']->id_user) {
                parent::redirect('/');
            }
        }

        parent::render('Servico/form.php', $model);
    }

    public static function excluir(): void {
        parent::isProtected();

        $model = new Servico();

        try {
            $id_service = (int) $_POST['id'];
            $existente = $model->getById($id_service);

            if ($existente === null || $existente->user_id_user != $_SESSION['user']->id_user) {
                throw new \Exception('você não tem permissão para excluir esse serviço');
            }

            $model->delete($id_service);
            parent::redirect('/');
        } catch (\Exception $e) {
            $model->setError($e->getMessage());
            self::redirectComMsg($model);
        }
    }

    public static function finalizar(): void {
        parent::isProtected();

        $model = new Servico();

        try {
            $id_service = (int) $_POST['id'];
            $existente = $model->getById($id_service);

            if ($existente === null || $existente->user_id_user != $_SESSION['user']->id_user) {
                throw new \Exception('você não tem permissão para finalizar esse serviço');
            }

            $model->finalizar($id_service);
            parent::redirect('/');
        } catch (\Exception $e) {
            $model->setError($e->getMessage());
            self::redirectComMsg($model);
        }
    }

    // guarda erro/sucesso na sessão
    private static function redirectComMsg(Servico $model): void {
        if (str_contains($model->getErrors(), '<li>')) {
            $_SESSION['erros'] = $model->getErrors();
        }

        if ($model->getSuccess() !== null) {
            $_SESSION['sucesso'] = $model->getSuccess();
        }

        parent::redirect('/');
    }
}
