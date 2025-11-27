# b7-web

# Qual a diferença entre FLOAT e INT?
O float são números com casas decimais como 2.5 já INT são valores inteiros como 1 e -2, sem casas decimais

# Qual a diferença entre a função floor() e ceil()?

O floor arredondará o número para baixo, ex: 2.7 -> 2
O ceil arredondará o número para cima: ex: 4.3 -> 5

# Para validar um dado enviado por formulário, preciso de alguma biblioteca externa? Por que?

Não necessariamente, tem funcões nativas do php como is_int filter_var dentre outras que podem validar um formulário

# Qual a lógica de dividir a conta de restaurante para as pessoas da mesa?
O formulário terá dois campos: valor da conta (float) e número de pessoas (int)
O envio do formulário é recebido pelo método POST e seus valores são convertidos de string para INT e FLOAT, se estiverem vazios
a verificação de tipos vai falhar e o usuário vau ter que digitar novamente.
Usamos is_float e is_int em um if para verificar o tipo, se ambos forem válidos dividimos o valor da conta pelo número de usuários e exibimos

