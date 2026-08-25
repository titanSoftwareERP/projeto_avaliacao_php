<?php
declare(strict_types=1);

class Servico
{
    private PDO $banco;
    
    public function __construct(PDO $banco)
    {
        $this->banco = $banco;
    }
    
    public function listar(array $filtros = []): array
    {
        // Monta a consulta com os filtros informados.
        $condicoes = [];
        $parametros = [];
        
        if (!empty($filtros['dataInicial'])) {
            $condicoes[] = 's.created_at >= :dataInicial';
            $parametros['dataInicial'] = $filtros['dataInicial'] . ' 00:00:00';
        }
        
        if (!empty($filtros['dataFinal'])) {
            $condicoes[] = 's.created_at <= :dataFinal';
            $parametros['dataFinal'] = $filtros['dataFinal'] . ' 23:59:59';
        }
        
        if (!empty($filtros['descricao'])) {
            $condicoes[] = 's.description LIKE :descricao';
            $parametros['descricao'] = '%' . $filtros['descricao'] . '%';
        }
        
        if (($filtros['status'] ?? '') === 'pendente') {
            $condicoes[] = 's.finished_at IS NULL';
        } elseif (($filtros['status'] ?? '') === 'finalizado') {
            $condicoes[] = 's.finished_at IS NOT NULL';
        }
        
        if (!empty($filtros['usuario']) && ctype_digit((string) $filtros['usuario'])) {
            $condicoes[] = 's.user_id_user = :usuario';
            $parametros['usuario'] = (int) $filtros['usuario'];
        }
        
        $sql = 'SELECT s.*, u.name AS usuario_nome, u.email AS usuario_email
            FROM service s
            INNER JOIN `user` u ON u.id_user = s.user_id_user';
        
        if ($condicoes) {
            $sql .= ' WHERE ' . implode(' AND ', $condicoes);
        }
        
        $sql .= ' ORDER BY s.created_at DESC';
        $consulta = $this->banco->prepare($sql);
        $consulta->execute($parametros);
        
        return $consulta->fetchAll();
    }
    
    public function buscar(int $id): ?array
    {
        $consulta = $this->banco->prepare(
            'SELECT s.*, u.name AS usuario_nome, u.email AS usuario_email
             FROM service s
             INNER JOIN `user` u ON u.id_user = s.user_id_user
             WHERE s.id_service = :id'
        );
        $consulta->execute(['id' => $id]);
        
        return $consulta->fetch() ?: null;
    }
    
    public function criar(string $descricao, float $valor, int $usuario): bool
    {
        $consulta = $this->banco->prepare(
            'INSERT INTO service (description, price, created_at, update_at, user_id_user)
             VALUES (:description, :price, NOW(), NOW(), :user)'
        );
        
        return $consulta->execute([
            'description' => $descricao,
            'price' => $valor,
            'user' => $usuario,
        ]);
    }
    
    public function atualizar(int $id, string $descricao, float $valor): bool
    {
        $consulta = $this->banco->prepare(
            'UPDATE service
             SET description = :description, price = :price, update_at = NOW()
             WHERE id_service = :id'
        );
        
        return $consulta->execute([
            'description' => $descricao,
            'price' => $valor,
            'id' => $id,
        ]);
    }
    
    public function excluir(int $id): bool
    {
        $consulta = $this->banco->prepare(
            'DELETE FROM service WHERE id_service = :id'
        );
        
        return $consulta->execute(['id' => $id]);
    }
    
    public function finalizar(int $id, float $comissao): ?array
    {
        // Atualiza o servico dentro de uma transacao.
        $this->banco->beginTransaction();
        
        try {
            $servico = $this->buscar($id);
            
            if (!$servico || $servico['finished_at'] !== null) {
                $this->banco->rollBack();
                
                return null;
            }
            
            $atualizar = $this->banco->prepare(
                'UPDATE service
                 SET finished_at = NOW(), commission_user = :commission, update_at = NOW()
                 WHERE id_service = :id AND finished_at IS NULL'
            );
            $atualizar->execute([
                'commission' => $comissao,
                'id' => $id,
            ]);
            
            if ($atualizar->rowCount() !== 1) {
                $this->banco->rollBack();
                
                return null;
            }
            
            $this->banco->commit();
            $servico['commission_user'] = $comissao;
            $servico['finished_at'] = date('Y-m-d H:i:s');
            
            return $servico;
        } catch (Throwable $erro) {
            if ($this->banco->inTransaction()) {
                $this->banco->rollBack();
            }
            
            throw $erro;
        }
    }
    
    public function totalDoUsuario(int $usuario): float
    {
        $consulta = $this->banco->prepare(
            'SELECT COALESCE(SUM(price), 0)
             FROM service
             WHERE user_id_user = :user'
        );
        $consulta->execute(['user' => $usuario]);
        
        return (float) $consulta->fetchColumn();
    }
    
    public function pendentesDoUsuario(int $usuario): array
    {
        $consulta = $this->banco->prepare(
            'SELECT *
             FROM service
             WHERE user_id_user = :user AND finished_at IS NULL
             ORDER BY created_at DESC
             LIMIT 5'
        );
        $consulta->execute(['user' => $usuario]);
        
        return $consulta->fetchAll();
    }
}
