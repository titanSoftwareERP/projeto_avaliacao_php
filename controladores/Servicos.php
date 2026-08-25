<?php
declare(strict_types=1);

class Servicos
{
    private Servico $servicos;
    
    public function __construct(Servico $servicos)
    {
        $this->servicos = $servicos;
    }
    
    private function calcularComissao(float $valorServico): float
    {
        // Define a comissao conforme o valor do servico.
        if ($valorServico <= 1000) {
            return $valorServico * 0.05;
        }
        
        if ($valorServico <= 10000) {
            return $valorServico * 0.10;
        }
        
        return $valorServico * 0.20;
    }
    
    public function salvar(): void
    {
        // Valida os dados antes de salvar o servico.
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $valorTexto = str_replace(',', '.', trim((string) ($_POST['valor'] ?? '')));
        $valor = is_numeric($valorTexto) ? (float) $valorTexto : 0;
        
        if ($descricao === '' || strlen($descricao) > 45 || $valor <= 0 || !is_finite($valor)) {
            mensagem('erro', 'Informe uma descrição de até 45 caracteres e um valor maior que zero.');
            redirecionar('servico-novo');
        }
        
        $id = (int) ($_POST['id'] ?? 0);
        try {
            if ($id > 0) {
                $servico = $this->servicos->buscar($id);
                
                if (!$servico) {
                    throw new RuntimeException('not-found');
                }
                
                if (!$this->servicos->atualizar($id, $descricao, $valor)) {
                    throw new RuntimeException('update-error');
                }
                
                mensagem('sucesso', 'Serviço alterado com sucesso.');
            } else {
                if (!$this->servicos->criar(
                    $descricao,
                    $valor,
                    (int) usuarioLogado()['id_user']
                )) {
                    throw new RuntimeException('create-error');
                }
                
                mensagem('sucesso', 'Serviço cadastrado com sucesso.');
            }
        } catch (Throwable) {
            mensagem('erro', 'Não foi possível salvar o serviço.');
        }
        
        redirecionar('dashboard');
    }
    
    public function excluir(): void
    {
        // Exclui o servico informado.
        $id = (int) ($_POST['id'] ?? 0);
        if (!$this->servicos->buscar($id)) {
            mensagem('erro', 'Serviço não encontrado.');
        } else {
            if ($this->servicos->excluir($id)) {
                mensagem('sucesso', 'Serviço excluído.');
            } else {
                mensagem('erro', 'Não foi possível excluir o serviço.');
            }
        }
        
        redirecionar('dashboard');
    }
    
    public function finalizar(): void
    {
        // Finaliza o servico e registra a comissao.
        $id = (int) ($_POST['id'] ?? 0);
        try {
            $servicoEncontrado = $this->servicos->buscar($id);
            
            if (!$servicoEncontrado || $servicoEncontrado['finished_at'] !== null) {
                mensagem('erro', 'Serviço inexistente ou já finalizado.');
                redirecionar('dashboard');
            }
            
            $comissao = $this->calcularComissao((float) $servicoEncontrado['price']);
            $servico = $this->servicos->finalizar($id, $comissao);
            
            if (!$servico) {
                mensagem('erro', 'Serviço inexistente ou já finalizado.');
            } else {
                $linha = sprintf(
                    "[%s] Serviço: #%d | Usuário: %s | E-mail: %s | Valor: R$ %s | Comissão: R$ %s%s",
                    date('Y-m-d H:i:s'),
                    $id,
                    $servico['usuario_nome'],
                    $servico['usuario_email'],
                    number_format((float) $servico['price'], 2, ',', '.'),
                    number_format((float) $servico['commission_user'], 2, ',', '.'),
                    PHP_EOL
                );
                $arquivo = dirname(__DIR__) . '/logs/emails.log';
                file_put_contents($arquivo, $linha, FILE_APPEND | LOCK_EX);
                mensagem('sucesso', 'Serviço finalizado e e-mail registrado.');
            }
        } catch (Throwable) {
            mensagem('erro', 'Não foi possível finalizar o serviço.');
        }
        
        redirecionar('dashboard');
    }
}
