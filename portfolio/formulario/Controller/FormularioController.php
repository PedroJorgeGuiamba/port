<?php
require_once __DIR__ . '/../Conexao/conector.php';

class FormularioController {
    private $conn;
    private $error;

    public function __construct() {
        $conexao = new Conector();
        $this->conn = $conexao->getConexao();
        $this->error = '';
    }

    public function register() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nome = filter_var($_POST['nome'] ?? '', FILTER_SANITIZE_STRING);
            $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $contacto = filter_var($_POST['contacto'] ?? null, FILTER_SANITIZE_NUMBER_INT);
            $mensagem = filter_var($_POST['mensagem'] ?? '', FILTER_SANITIZE_STRING);

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->error = "Por favor, insira um endereço de email válido.";
                return false;
            }

            if (empty($mensagem)) {
                $this->error = "Por favor, insira uma mensagem.";
                return false;
            }

            $stmt = $this->conn->prepare("INSERT INTO mensagem (nome, email, contacto, mensagem) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssis", $nome, $email, $contacto, $mensagem);

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: /pedrojorgeguiamba/portfolio/index.php");
                return true;
            } else {
                $this->error = "Falha no registo. Tente novamente.";
                $stmt->close();
                return false;
            }
        }
        return true;
    }

    public function getError() {
        return $this->error;
    }
}

$controller = new FormularioController();
$controller->register();
$error = $controller->getError();
?>