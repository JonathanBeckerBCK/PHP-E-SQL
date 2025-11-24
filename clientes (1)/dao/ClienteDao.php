<?php

require_once("modelo/Cliente.php");
require_once("modelo/ClientePJ.php");
require_once("modelo/ClientePF.php");
require_once("util/Conexao.php");

// Persistir o objeto no banco de dados
class ClienteDao {

    public function inserir(Cliente $cliente)
    {
        $sql = "INSERT INTO clientes(tipo, nome_social, email, nome, cpf, razao_social, cnpj) VALUES (?, ?, ?, ?, ?, ?, ?)";

        $conn = Conexao::getConexao();
        $stmt = $conn->prepare($sql); 
        if($cliente instanceof ClientePF)
        {
            $stmt->execute(array($cliente->getTipo(), $cliente->getNomeSocial(), $cliente->getEmail(), $cliente->getNomeCompleto(), $cliente->getCpf(), null, null));
        }
        else if($cliente instanceof ClientePJ)
        {
            $stmt->execute(array($cliente->getTipo(), $cliente->getNomeSocial(), $cliente->getEmail(), null, null, $cliente->getRazaoSocial(), $cliente->getCnpj()));
        }

    }

    public function listar()
    {
        $sql = "SELECT * FROM clientes";
        
        $conn = Conexao::getConexao();
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $dados = $stmt->fetchAll();

        return $dados;
    }

}