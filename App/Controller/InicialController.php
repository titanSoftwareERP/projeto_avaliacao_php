<?php
namespace App\Controller;

use App\Model\Servico;

final class InicialController extends Controller {
    public static function index(): void {
        parent::isProtected();

        $id_user = $_SESSION['user']->id_user;

        $model = new Servico();
        $model->getAll([
            'nome_servico' => $_GET['servico'] ?? null,
            'nome_usuario' => $_GET['usuario'] ?? null,
            'status' => $_GET['status'] ?? null,
            'periodo_inicial' => $_GET['data_inicio'] ?? null,
            'periodo_final' => $_GET['data_fim'] ?? null,
        ]);
        $model->getPendentes($id_user);
        $model->getUltimos($id_user);
        $model->getTotalPorUsuario($id_user);

        parent::render('Inicial/home.php', $model);
    }
}