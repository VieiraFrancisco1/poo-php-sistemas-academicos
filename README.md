# Projeto POO PHP - Sistemas Acadêmicos

Projeto em PHP 8 com orientação a objetos, organizado em atividades e seguindo boas práticas de tipagem forte, encapsulamento, herança, interfaces, polimorfismo e injeção de dependência.

## Estrutura

- `src/` - Código fonte principal
  - `Interfaces/` - Interfaces do projeto
  - `Models/` - Classes de domínio
  - `Services/` - Serviços e lógica de relatório
  - `Traits/` - Traits reutilizáveis
- `atividade1/` a `atividade5/` - Exemplos de uso separados por atividade
- `tests/` - Scripts de teste simples

## Executar cada atividade

Use o PHP embutido ou execute diretamente o arquivo PHP:

```bash
php atividade1/index.php
php atividade2/index.php
php atividade3/index.php
php atividade4/index.php
php atividade5/index.php
```

## Executar com servidor interno do PHP

```bash
cd atividade1
php -S localhost:8000
```

Em seguida abra `http://localhost:8000/index.php` no navegador. Para outras atividades, abra o diretório correspondente.

## Executar testes

```bash
php tests/test_atividade1.php
php tests/test_atividade2.php
php tests/test_atividade3.php
php tests/test_atividade4.php
php tests/test_atividade5.php
```
