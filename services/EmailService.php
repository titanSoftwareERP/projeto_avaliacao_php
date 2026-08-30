<?php

class EmailService
{
    public static function enviarFinalizacao(
        string $emailDestino,
        string $descricaoServico
    ): bool {
        $assunto = 'Serviço finalizado';

        $mensagem = "Olá!\n\n";
        $mensagem .= "O serviço {$descricaoServico} foi finalizado com sucesso.\n\n";
        $mensagem .= "JM Informática";

        $headers = [
            'From: sistema@jminformatica.com',
            'Content-Type: text/plain; charset=UTF-8'
        ];

        //configurar em prod um SMTP adequado
        return mail(
            $emailDestino,
            $assunto,
            $mensagem,
            implode("\r\n", $headers)
        );
    }
}