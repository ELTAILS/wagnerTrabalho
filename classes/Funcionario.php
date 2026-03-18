<?php

require_once "./classes/Database.php";

class Funcionario {
    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function cadastrarFuncionario(string $nome, string $email, string $senha, string $cpf): void {
        $sql = "INSERT INTO funcionarios (nome,email,senha,cpf) VALUES (:n, :e, :s,:c)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':n',$nome);
        $stmt->bindValue(':e',$email);
        $stmt->bindValue(':s',$senha);
        $stmt->bindValue(':c',$cpf);
        $stmt->execute();
    }

    public function acharEmail(string $email): ?array {
        $sql = "SELECT * FROM funcionarios WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':email',$email);
        $stmt->execute();
        return $stmt->fetch() ?: null; 
    }

    public function listarFuncionarios(): array {
        $sql = "SELECT * FROM funcionarios";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}