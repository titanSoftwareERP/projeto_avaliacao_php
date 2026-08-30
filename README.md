## MINHAS decisões baseadas na estrutura proposta pelo teste

## Limitações conhecidas ! ! !

O enunciado do teste não define nenhum tipo de nível ou perfil de usuário, como administrador ou funcionário comum. Na própria estrutura da tabela `user` também não existe nenhum campo relacionado a isso, como `role`, `perfil` ou `is_admin`.

Por conta disso, no sistema atual qualquer usuário autenticado consegue visualizar os serviços cadastrados pelos outros usuários e também consegue alterar, excluir ou finalizar esses serviços.

Optei por não criar uma restrição para que cada usuário só pudesse alterar os próprios serviços, porque isso não foi definido no enunciado e também não existe nada na modelagem proposta que indique esse tipo de controle.

Além disso, o próprio enunciado fala que o dashboard deve mostrar os serviços prestados pelos funcionários, o que interpretei como uma visão geral do sistema e não somente dos serviços do usuário logado.

## Banco de dados

Na estrutura do diagrama atual, a tabela `user` traz a coluna `password` como `VARCHAR(45)`. O problema é que estou usando `password_hash()` para salvar as senhas e, usando bcrypt, o hash gerado possui 60 caracteres.

Se eu mantivesse `VARCHAR(45)`, a senha seria cortada ao salvar no banco e depois nunca iria bater no `password_verify()`. Por isso aumentei o tamanho dessa coluna para comportar o hash corretamente.

Outra decisão foi não criar uma coluna `status` na tabela de serviços. O próprio `finished_at` já consegue definir isso: se estiver `NULL`, o serviço está pendente; se possuir uma data, o serviço está finalizado.

Preferi fazer dessa forma para não ter duas informações representando a mesma coisa. Poderia acontecer, por exemplo, de um serviço estar com status "Finalizado", mas com `finished_at` vazio.

Também coloquei `finished_at IS NULL` nas operações de finalizar e atualizar um serviço. Dessa forma, um serviço que já foi finalizado não pode ser processado novamente e também não pode ter seu valor alterado depois que a comissão já foi calculada.


## Arquitetura

Em vez de usar um `index.php` roteando tudo via `switch`, cada ação possui seu próprio arquivo de entrada dentro de `/public`, como `login.php`, `dashboard.php`, `cadastro_servico.php`, entre outros.

Para um projeto desse tamanho achei mais simples dessa forma, porque fica fácil de identificar qual arquivo recebe cada requisição sem precisar criar uma estrutura de rotas maior.

No momento de finalizar um serviço, decidi não receber o preço pelo formulário. O método `finalizar()` recebe somente o ID do serviço e busca o preço diretamente no banco antes de calcular a comissão.

Fiz dessa forma porque o preço é uma informação que não deve ser confiada ao formulário. Se ele viesse pelo `POST`, seria possível alterar esse valor manualmente antes de enviar a requisição e interferir no cálculo da comissão.

Também separei o envio de e-mail do `Service.php`. O Model continua responsável pelas informações do serviço e pelo banco de dados, enquanto o `EmailService.php` ficou dentro da pasta `services`.

Achei mais organizado porque envio de e-mail não é uma responsabilidade do Model. Dessa forma também evito misturar código de PDO e envio de e-mail dentro da mesma classe.

O `FinalizarServicoController` ficou responsável por controlar a sequência da operação: primeiro busca o serviço, depois finaliza e, somente se a finalização der certo, tenta enviar o e-mail.

Também decidi que uma falha no envio do e-mail não deve desfazer a finalização do serviço. O serviço já foi finalizado corretamente no banco, então se o envio do e-mail falhar, o sistema apenas informa isso ao usuário.


## Regras de negócio

O cálculo da comissão foi separado no método `calcularComissao()`, porque é uma regra que depende somente do valor do serviço e não precisa acessar o banco.

Considerei as seguintes faixas:

- valores até R$ 1.000,00: 5%;
- valores acima de R$ 1.000,00 até R$ 10.000,00: 10%;
- valores acima de R$ 10.000,00: 20%.

Essa foi a interpretação que adotei para o que apresentado no enunciado do teste.

Para serviços finalizados, bloqueei a edição. O motivo é que a comissão é calculada utilizando o valor do serviço no momento da finalização. Se fosse possível editar o preço depois, o valor do serviço poderia deixar de corresponder à comissão que já está salva no banco.

Na exclusão optei por permitir excluir tanto serviços pendentes quanto finalizados. O enunciado pede a opção de exclusão e não define nenhuma restrição nesse caso. Diferente da edição, a exclusão remove o registro inteiro, então não permanece um preço diferente da comissão salva.

No filtro por período utilizei o campo `created_at`. O enunciado fala em serviços prestados dentro de um período, mas não especifica se deveria ser utilizada a data de criação ou a data de finalização. Considerei `created_at` por representar quando o serviço entrou no sistema.

Como `created_at` é um `DATETIME`, na data inicial utilizo `00:00:00` e na data final `23:59:59`. Sem isso, um filtro até determinada data poderia acabar ignorando os serviços cadastrados durante aquele mesmo dia.

Nos filtros de descrição e usuário utilizei `LIKE` com `%` antes e depois do texto. Assim não é necessário digitar exatamente o nome completo do serviço ou do usuário para localizar um registro.


## Segurança

As páginas que precisam de autenticação passam pelo `auth_check.php`, que verifica se existe um usuário autenticado na sessão antes de permitir o acesso.

No cadastro de serviço, o ID do usuário não vem de um campo do formulário. Ele é obtido diretamente de `$_SESSION['id_user']`. Dessa forma o usuário não consegue alterar um campo escondido no navegador e cadastrar um serviço em nome de outra pessoa.

No fluxo de edição faço a verificação do serviço duas vezes. A primeira acontece quando o formulário é aberto e a segunda quando o formulário é enviado.

Isso é necessário porque o serviço pode estar pendente quando a tela é aberta e ser finalizado em outra aba antes do usuário clicar em salvar. A segunda verificação impede que um serviço já finalizado seja alterado nesse intervalo.

As ações de excluir e finalizar inicialmente estavam sendo feitas por links usando `GET`. Depois alterei as duas para formulários com `POST`, porque são operações que modificam dados no sistema e não deveriam ser executadas somente acessando uma URL.


## Limitações conhecidas

O envio de e-mail está utilizando a função `mail()` nativa do PHP. Para o ambiente do teste isso é suficiente, mas em um ambiente de produção seria necessário configurar corretamente o servidor de e-mail ou utilizar uma solução SMTP (consigo testar via mailpit do laragon).

Os filtros por descrição e nome do usuário utilizam `LIKE`. A comparação entre letras maiúsculas, minúsculas e acentos depende da `collation` configurada no banco de dados.