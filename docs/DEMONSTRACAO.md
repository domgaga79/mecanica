# Demonstração Orçamentaria Express

## Recursos

- Login demonstrativo sem senha pública.
- Proteção CSRF.
- Sessão demonstrativa com restrições de acesso.
- Tema claro e escuro.
- Preservação do CSS original.

## Ambiente atual

A implantação atual utiliza a empresa demonstrativa
ID 23 e o usuário ID 18, com nível vendedor.

Esses identificadores são específicos desta implantação.
Não ativar em outro banco sem revisar a configuração.

## Ativação

A demonstração permanece desativada por padrão.

O marcador privado .demo-enabled controla a ativação
e não deve ser versionado.

## Desativação

Remover o marcador .demo-enabled.

## Limitações

A demonstração utiliza restrições de aplicação
e transações PDO configuradas como somente leitura.

Essas medidas não equivalem a um usuário de banco
com permissões exclusivamente de leitura.

A validação visual e a auditoria completa de segurança
devem preceder a disponibilização pública.
