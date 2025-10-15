<?php
// Recebendo os dados do formulário via POST e armazenando em variáveis
$nome = $_POST['nome_completo'];
$idade = $_POST['idade_colaborador'];
$profissao = $_POST['profissao_colaborador'];
$salario = $_POST['salario_pretendido'];
$experiencia = $_POST['experiencia_anterior'];

// Exibindo os dados recebidos
echo "<h2>Dados do Cadastro Recebido</h2>";
echo "Nome Completo: $nome <br>";
echo "Idade: $idade anos <br>";
echo "Profissão: $profissao <br>";
echo "Salário Pretendido: R$ $salario <br>";
echo "Experiência Anterior: $experiencia <br><br>";

// Mensagem personalizada
echo "<strong>Mensagem:</strong> Olá, $nome! Agradecemos seu interesse em trabalhar conosco como $profissao. Entraremos em contato caso seu perfil seja compatível com nossa vaga.<br><br>";

// Comentário reflexivo (mínimo 50 palavras)
echo "<h3>Comentário do Desenvolvedor</h3>";
echo "O maior desafio ao desenvolver este código foi organizar o fluxo entre o HTML e o PHP para garantir que todos os dados fossem recebidos corretamente pelo método POST. Decidi organizar os campos no formulário de forma clara, com rótulos bem definidos, para facilitar o preenchimento pelo usuário e evitar erros. Usei variáveis nomeadas de forma intuitiva para manter o código legível e facilitar futuras manutenções.";
?>
