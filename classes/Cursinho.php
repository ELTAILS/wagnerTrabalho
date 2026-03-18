<?php

require_once 'Database.php';

class Cursinho {
    private $db;

    public function __construct(){
        $this->db = (new Database())->connect();;
    }

    // id	titulo	descricao	preco	professor	duracao	data_atualizacao	


    public function criarCursinho(string $titulo, string $descricao, float $preco, string $professor, int $duracao): void {
        $sql = "INSERT INTO cursinhos (titulo, descricao, preco, professor, duracao, data_atualizacao) VALUES (:t,:de,:pre,:pro,:du, NOW() )";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':t',$titulo);
        $stmt->bindValue(':de',$descricao);
        $stmt->bindValue(':pre',$preco);
        $stmt->bindValue(':pro',$professor);
        $stmt->bindValue(':du',$duracao);
        $stmt->execute();
    }

    public function listarCursinhos(): ?array {
        $sql = "SELECT * FROM cursinhos";
        $stmt = $this->db->query($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}