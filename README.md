---
title: README.md

---

# Trabalho Final DS122 Desenvolvimento Web I - Projeto Fast type

## Autores
Ender Efrain Ruiz, Kaio Nicolas Ferreira Rodrigues, Thiago Cesar Magalhães, Yohan Brancalhão Cys.

---

## Requisitos 
 - Ter o **XAMPP** (ou WAMP/LAMP) instalado.

---

## Sobre o Projeto

Projeto final desenvolvido para a disciplina de Desenvolvimento Web. O objetivo foi criar uma aplicação **Full Stack** de teste de digitação (inspirada no *MonkeyType*), focando na performance do front-end e na integridade relacional do back-end.

A aplicação não apenas testa a velocidade do usuário, mas gerencia um ecossistema completo com **autenticação**, **histórico de partidas** e um sistema competitivo de **Ligas Privadas**.

---

## Arquitetura e Tecnologias

A stack foi escolhida para consolidar os conceitos de desenvolvimento web clássico (LAMP Stack) com a utilização de bootstrap 5.3 nop front-end e nem um framework no back-end.

* **Front-end:**
    * **JavaScript (Vanilla ES6+):** Lógica do jogo, manipulação do DOM em tempo real, validação de input e requisições assíncronas (Fetch API).
    * **CSS3:** Bootstrap 5.3 (Utilizado para estrutura de grid, utilitários de display e responsividade), com estilização customizada (Theming) para Dark Mode via `estilo.css`.
    * **HTML5:** Estrutura semântica.

* **Back-end:**
    * **PHP 8 (Procedural):** Gerenciamento de rotas, controle de sessão (`$_SESSION`), autenticação e APIs internas.
    * **Segurança:** Implementação de Hashing de senhas (`password_hash`/`password_verify`) e sanitização de inputs (`mysqli_real_escape_string` e Prepared Statements) contra SQL Injection.

* **Banco de Dados:**
    * **MySQL**: Modelagem relacional normalizada (3FN) para garantir integridade dos dados entre usuários, partidas e ligas.

---

## Instalação

1.  **Clone o projeto** para a pasta do servidor (**htdocs**).
2.  **Configurar o Banco de Dados:**
    * Abra o seu navegador e vá para o endereço do script de criação automática:
    * URL: `http://localhost/typing-game-web-01/db/create_db_tables.php`
    * *Isso irá criar o banco `typinggame` e todas as tabelas necessárias automaticamente.*

3.  **Acessar o Projeto:**
    * Abra `http://localhost/typing-game-web-01/` no navegador onde será guiado a uma tela de login.

---

## Sistema de Login (login.php, login_action.php, auth.php, logout.php)

O controle de acesso foi implementado utilizando PHP Sessions e boas práticas de segurança de dados.

* **Criptografia de Senhas:** Utilização de `password_hash()` (Bcrypt/Argon2) no registro, garantindo que senhas nunca sejam armazenadas em texto plano no banco de dados.
* **Verificação Segura:** O login utiliza `password_verify()` para comparar a entrada do usuário contra o hash armazenado, prevenindo ataques de *timing*.
* **Controle de Sessão (State Management):** O estado de login é gerenciado via `$_SESSION`. Um script *middleware* (`auth_check.php`) atua como guardião em todas as rotas protegidas, redirecionando usuários não autenticados para o login.
* **Validação de Integridade:** O back-end realiza checagens prévias de unicidade para E-mail e Username antes de permitir novos cadastros, evitando duplicidade e erros de SQL.
* **Tratamento e Filtro:** Garante que o e-mail tenha formato válido com `filter_var()`, que os campos não estejam vazios com `empty()` e que as senhas possuam um comprimento mínimo e máximo usando `strlen()`.

**Fluxo de Dados:**
`Formulário` ➔ `Sanitização` ➔ `Verificação (Hash)` ➔ `Session Start` ➔ `Acesso Liberado`

---

## Lógica do Jogo (script.js , save_score.php)

O núcleo do jogo funciona como uma aplicação **Event-Driven** (orientada a eventos), otimizada para evitar gargalos de renderização no navegador.

* **Renderização Otimizada:** Utilização de `DocumentFragment` para montar o lote de palavras na memória e injetá-las no DOM de uma única vez, minimizando *reflows* e *repaints*.
* **Motor de Digitação:** Um único *Event Listener* gerencia a validação. Inclui mecânica **Start-on-Type** (o timer só inicia na primeira interação) e validação granular (classe CSS aplicada letra por letra).
* **Buffer Infinito:** O estado do jogo monitora o progresso do usuário. Se o buffer de palavras cair abaixo de um limite (threshold), um novo lote é gerado e anexado automaticamente, criando um fluxo infinito.
* **Persistência Assíncrona:** Ao fim do timer, o input é bloqueado e a pontuação é enviada via **Fetch API** (JSON) para o back-end PHP, garantindo que o registro no MySQL ocorra sem recarregar a página.

**Fluxo de Dados:**
`Input` ➔ `Validação Visual` ➔ `Buffer Check (Gera Palavras)` ➔ `Timer=0` ➔ `Fetch(POST)` ➔ `MySQL`

---

## Modelagem do Banco de Dados (db_connect.php , create_db_tables.php)

O banco `typinggame` foi estruturado com as seguintes tabelas e relacionamentos:

* **`users`**: Tabela mestre de usuários.
    * *Constraints:* E-mail e Nome únicos.
* **`matches`**: Histórico de partidas (1:N com Users).
    * *Foreign Key:* `user_id` -> `users(id)`.
* **`leagues`**: Salas criadas pelos usuários.
    * *Atributos:* `codigo` (Unique), `keyword` (Senha da sala).
* **`league_members`**: Tabela associativa (N:N).
    * *Foreign Keys:* Vincula `league_id` e `user_id`

---

## Lógica de Ligas (create_league.php,  join_league.php)

O sistema de salas privadas utiliza uma lógica robusta de identificação e acesso.

* **Geração de Código Único:** Algoritmo que gera IDs alfanuméricos de 6 dígitos (`A1B2C3`) com verificação automática de colisão no banco de dados, garantindo endereços únicos para cada liga.
* **Controle de Acesso:** Validação dupla (Código da Liga + Senha definida pelo dono) para entrada de novos membros.
* **Vinculação Automática:** O criador da liga é automaticamente inserido como membro e proprietário na mesma transação de criação.

**Fluxo de Criação:**
`Input Senha` ➔ `Gerar Código(Random)` ➔ `Check Colisão(DB)` ➔ `Insert Liga` ➔ `Insert Membro(Dono)`
