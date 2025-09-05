<?php
// Verifica se os dados foram enviados via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Captura e limpa os dados do formulário
    $nome = htmlspecialchars(trim($_POST["nome"]));
    $email = htmlspecialchars(trim($_POST["email"]));

    // Verifica se ambos os campos foram preenchidos
    if (!empty($nome) && !empty($email)) {
        // Monta a linha para salvar no arquivo
        $linha = "$nome, $email" . PHP_EOL;

        // Salva os dados no arquivo
        file_put_contents("usuarios.txt", $linha, FILE_APPEND);

        // Mensagem de sucesso
        echo "<h2>Cadastro realizado com sucesso!</h2>";
        echo "<p><a href='index.html'>Voltar</a></p>";
    } else {
        // Mensagem de erro se campos estiverem vazios
        echo "<p>Preencha todos os campos.</p>";
    }
}
?>

