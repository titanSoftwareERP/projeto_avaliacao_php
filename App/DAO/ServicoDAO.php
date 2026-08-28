<?php

namespace App\DAO;

use App\Model\Servico;

final class ServicoDAO extends DAO
{
    public function __construct()
    {
        parent::__construct();
    }

    public function save(Servico $model): Servico
    {
        return ($model->id_service == null) ? $this->insert($model) : $this->update($model);
    }

    public function insert(Servico $model): Servico
    {
        $sql = "INSERT INTO service (description, price, created_at, user_id_user) VALUES (?, ?, NOW(), ?)";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->bindValue(1, $model->description);
        $stmt->bindValue(2, $model->price);
        $stmt->bindValue(3, $model->user_id_user);
        $stmt->execute();

        $model->id_service = parent::$conexao->lastInsertId();

        return $model;
    }

    public function update(Servico $model): Servico
    {
        $sql = "UPDATE service SET description = ?, price = ?, update_at = NOW() WHERE id_service = ?";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->bindValue(1, $model->description);
        $stmt->bindValue(2, $model->price);
        $stmt->bindValue(3, $model->id_service);
        $stmt->execute();

        return $model;
    }

    public function selectById(int $id_service): ?Servico
    {
        $sql = "SELECT * FROM service WHERE id_service = ?";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->bindValue(1, $id_service);
        $stmt->execute();

        return $stmt->fetchObject("App\Model\Servico");
    }

    public function select(array $filtros = []): array
    {
        $sql = "SELECT service.*, user.name AS nome_usuario,
                       IF(service.finished_at IS NULL, 'Pendente', 'Finalizado') AS status
                FROM service
                JOIN user ON user.id_user = service.user_id_user
                WHERE 1 = 1";
        $params = [];

        if (!empty($filtros['periodo_inicial']) && !empty($filtros['periodo_final'])) {
            $sql .= " AND service.created_at BETWEEN ? AND ?";
            // created_at tem hora tbm, sem isso o BETWEEN só pega meia-noite do dia final
            $params[] = $filtros['periodo_inicial'] . " 00:00:00";
            $params[] = $filtros['periodo_final'] . " 23:59:59";
        }

        if (!empty($filtros['nome_servico'])) {
            $sql .= " AND service.description LIKE ?";
            $params[] = "%{$filtros['nome_servico']}%";
        }

        if (!empty($filtros['status'])) {
            $sql .= " AND IF(service.finished_at IS NULL, 'Pendente', 'Finalizado') = ?";
            $params[] = $filtros['status'];
        }

        if (!empty($filtros['nome_usuario'])) {
            $sql .= " AND user.name LIKE ?";
            $params[] = "%{$filtros['nome_usuario']}%";
        }

        if (!empty($filtros['user_id_user'])) {
            $sql .= " AND service.user_id_user = ?";
            $params[] = $filtros['user_id_user'];
        }

        $sql .= " ORDER BY service.created_at DESC";

        $stmt = parent::$conexao->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(DAO::FETCH_CLASS, "App\Model\Servico");
    }

    public function selectPendentesPorUsuario(int $id_user, int $limit = 5): array
    {
        $sql = "SELECT * FROM service
                WHERE finished_at IS NULL AND user_id_user = ?
                ORDER BY created_at DESC
                LIMIT ?";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->bindValue(1, $id_user, \PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(DAO::FETCH_CLASS, "App\Model\Servico");
    }

    public function totalPorUsuario(int $id_user): float
    {
        $sql = "SELECT SUM(price) AS total FROM service WHERE user_id_user = ?";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->bindValue(1, $id_user);
        $stmt->execute();

        return (float) $stmt->fetchColumn();
    }

    public function finalizar(int $id_service, float $commission): bool
    {
        $sql = "UPDATE service SET finished_at = NOW(), commission_user = ? WHERE id_service = ?";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->bindValue(1, $commission);
        $stmt->bindValue(2, $id_service);

        return $stmt->execute();
    }

    public function delete(int $id_service): bool
    {
        $sql = "DELETE FROM service WHERE id_service = ?";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->bindValue(1, $id_service);
        return $stmt->execute();
    }
}
