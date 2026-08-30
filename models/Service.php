<?php
require_once __DIR__ . '/../config/Database.php';

class Service
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    // faixas conforme o enuncioado do teste
    public static function calcularComissao(float $valor): float
    {
        if ($valor <= 1000) {
            return $valor * 0.05;
        } elseif ($valor <= 10000) {
            return $valor * 0.10;
        } else {
            return $valor * 0.20;
        }
    }

    public function criarServico(string $descricao, float $preco, int $idUser): bool
    {
        $sql = "INSERT INTO service (description, price, user_id_user)
                VALUES (:description, :price, :user_id_user)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':description' => $descricao,
            ':price' => $preco,
            ':user_id_user' => $idUser
        ]);
    }

    public function calcularTotalPorUsuario(int $idUser): float
    {
        $sql = "SELECT SUM(price) 
                FROM service 
                WHERE user_id_user = :idUser";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':idUser' => $idUser
        ]);

        $total = $stmt->fetchColumn();

        return (float) ($total ?? 0);
    }

    public function buscarUltimosServicos(int $limite): array
    {
        $sql = "SELECT id_service, description
                FROM service
                ORDER BY created_at DESC
                LIMIT :limite";

        $stmt = $this->pdo->prepare($sql);
        // o LIMIT precisa ser enviado como inteiro para o mysql
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function buscarPendentes(int $idUser, int $limite): array
    {
        $sql = "SELECT id_service, description
                FROM service
                WHERE user_id_user = :idUser
                AND finished_at IS NULL
                ORDER BY created_at DESC
                LIMIT :limite";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':idUser', $idUser, PDO::PARAM_INT);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function buscarServicos(array $filtros = []): array
    {
        $sql = "SELECT s.*, u.name AS user_name
                FROM service s
                JOIN user u ON s.user_id_user = u.id_user";

        $condicoes = [];
        $params = [];

        if (!empty($filtros['descricao'])) {
            $condicoes[] = "s.description LIKE :descricao";
            $params[':descricao'] = '%' . $filtros['descricao'] . '%';
        }

        if (!empty($filtros['usuario'])) {
            $condicoes[] = "u.name LIKE :usuario";
            $params[':usuario'] = '%' . $filtros['usuario'] . '%';
        }

        if (!empty($filtros['status'])) {
            if ($filtros['status'] === 'pendente') {
                $condicoes[] = "s.finished_at IS NULL";
            } elseif ($filtros['status'] === 'finalizado') {
                $condicoes[] = "s.finished_at IS NOT NULL";
            }
        }

        if (!empty($filtros['data_inicio'])) {
            $condicoes[] = "s.created_at >= :data_inicio";
            $params[':data_inicio'] = $filtros['data_inicio'] . ' 00:00:00';
        }

        if (!empty($filtros['data_fim'])) {
            $condicoes[] = "s.created_at <= :data_fim";
            $params[':data_fim'] = $filtros['data_fim'] . ' 23:59:59';
        }

        if (!empty($condicoes)) {
            $sql .= " WHERE " . implode(" AND ", $condicoes);
        }


        $sql .= " ORDER BY s.created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }


    // o preço vem diretamente no banco para não confiar em um valor enviado pelo formulário
    public function finalizar(int $id): bool
    {
        $sql = "SELECT price
            FROM service
            WHERE id_service = :id
              AND finished_at IS NULL";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id
        ]);

        $preco = $stmt->fetchColumn();

        if ($preco === false) {
            return false;
        }

        $comissao = Service::calcularComissao((float) $preco);

        $sql = "UPDATE service
            SET finished_at = NOW(),
                commission_user = :comissao
            WHERE id_service = :id
              AND finished_at IS NULL";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':comissao' => $comissao,
            ':id' => $id
        ]);
    }

    // traz todos os dados do serviço porque este método também é reutilizado nos fluxos de edição e finalização
    public function buscarPorId(int $id): array|false
    {
        $sql = "SELECT s.*, u.name AS user_name, u.email AS user_email
            FROM service s
            JOIN user u ON s.user_id_user = u.id_user
            WHERE s.id_service = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch();
    }

    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM service
            WHERE id_service = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        //comada extra pra realmente confirmar que excluiu o registro
        return $stmt->rowCount() > 0;
    }

    public function atualizar(int $id, string $descricao, float $preco): bool
    {
        $sql = "UPDATE service
            SET description = :description,
                price = :price,
                update_at = CURRENT_TIMESTAMP
            WHERE id_service = :id
              AND finished_at IS NULL";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':description' => $descricao,
            ':price' => $preco,
            ':id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }
}