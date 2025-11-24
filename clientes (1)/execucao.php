<?php

require_once("modelo/ClientePF.php");
require_once("modelo/ClientePJ.php");
require_once("util/Conexao.php");
require_once("dao/ClienteDao.php");

//Teste da conexão com o banco
$pdo = Conexao::getConexao();
//print_r($pdo);
//exit;


do {
    echo "\n\n----CADASTRO DE CLIENTES----\n";
    echo "1- Cadastrar Cliente PF\n";
    echo "2- Cadastrar Cliente PJ\n";
    echo "3- Listar Clientes\n";
    echo "4- Buscar Cliente\n";
    echo "5- Excluir Cliente\n";
    echo "0- Sair\n";

    $opcao = readline("Informe a opção: ");
    switch ($opcao) {
        case 1:
            
            $cliente = new ClientePF();
            $cliente->setNomeSocial(readline("Informe o Nome Social:"));
            $cliente->setEmail(readline("Informe o Email:"));
            $cliente->setNome(readline("Informe o Nome:"));
            $cliente->setCpf(readline("Informe o Cpf:"));

            // Persistir o objeto no banco de dados

            $dao = new ClienteDao();
            $dao->inserir($cliente);
            print "Cliente PF inserido com sucesso!";

            break;

        case 2:
            
            $cliente = new ClientePJ();
            $cliente->setNomeSocial(readline("Informe o Nome Social:"));
            $cliente->setEmail(readline("Informe o Email:"));
            $cliente->setRazaoSocial(readline("Informe a Razão Social:"));
            $cliente->setCnpj(readline("Informe Cnpj:"));

            // Persistir o objeto no banco de dados

            $dao = new ClienteDao();
            $dao->inserir($cliente);
            print "Cliente PJ inserido com sucesso!";

            break;

        case 3:
            
            $dao = new ClienteDao;
            $cliente = $dao->listar();
            //print_r($cliente);

            foreach ($cliente as $c)
            {
                print $c["id"] . " - " . $c["nome_social"] . "\n";
            }

            break;

        case 4:
            echo "Não implementado!\n";
            break;

        case 5:
            echo "Não implementado!\n";
            break;

        case 0:
            echo "Programa encerrado!\n";
            break;

        default:
            echo "Opção inválida!";
    }
} while($opcao != 0);
