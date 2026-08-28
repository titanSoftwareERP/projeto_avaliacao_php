<?php
namespace App\Model;

use App\DAO\ServicoDAO;

class Servico extends Model {
    public ?int $id_service = null;
    public ?string $description = null;
    public ?float $price = null;
    public ?string $created_at = null;
    public ?string $update_at = null;
    public ?string $finished_at = null;
    public ?float $commission_user = null;
    public ?int $user_id_user = null;
    public ?string $nome_usuario = null;
    public ?string $status = null;
    public array $pendentes = [];
    public array $ultimos = [];
    public float $total = 0;

    function save(): Servico {
        return (new ServicoDAO())->save($this);
    }

    function getById(int $id_service): ?Servico {
        return (new ServicoDAO())->selectById($id_service);
    }

    function getAll(array $filtros = []): array {
        $this->rows = (new ServicoDAO())->select($filtros);
        return $this->rows;
    }

    function getPendentes(int $id_user, int $limit = 5): array {
        $this->pendentes = (new ServicoDAO())->selectPendentesPorUsuario($id_user, $limit);
        return $this->pendentes;
    }

    function getUltimos(int $id_user, int $limit = 5): array {
        $this->ultimos = array_slice((new ServicoDAO())->select(['user_id_user' => $id_user]), 0, $limit);
        return $this->ultimos;
    }

    function getTotalPorUsuario(int $id_user): float {
        $this->total = (new ServicoDAO())->totalPorUsuario($id_user);
        return $this->total;
    }

    function delete(int $id_service): bool {
        return (new ServicoDAO())->delete($id_service);
    }

    function finalizar(int $id_service): bool {
        $servico = $this->getById($id_service);
        $comissao = $this->calcularComissao($servico->price);

        $finalizado = (new ServicoDAO())->finalizar($id_service, $comissao);

        if ($finalizado) {
            $this->enviaemail($servico, $comissao);
        }

        return $finalizado;
    }

    // regra de comissão do pdf: <=1000 é 5%, >1000 é 10%, >10000 é 20%
    private function calcularComissao(float $price): float {
        if ($price > 10000) {
            return $price * 0.20;
        }
        if ($price > 1000) {
            return $price * 0.10;
        }
        return $price * 0.05;
    }

    private function enviaemail(Servico $servico, float $comissao): void {
        $usuario = (new Usuario())->getById($servico->user_id_user);

        $assunto = "Serviço #{$servico->id_service} finalizado";
        $mensagem = "O serviço \"{$servico->description}\" foi finalizado.\n"
            . "Valor: R$ " . number_format($servico->price, 2, ',', '.') . "\n"
            . "Comissão: R$ " . number_format($comissao, 2, ',', '.');

        mail($usuario->email, $assunto, $mensagem);
    }
}
