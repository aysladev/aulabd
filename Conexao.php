<?php
class Conexao
{
    private $host; //atributos
    private $port;
    private $database;
    private $username;
    private $password;
    private $pdo;

    public function __construct($host, $port, $database, $username, $password) //metodo construtor
    {
        $this->host = $host;
        $this->port = $port;
        $this->database = $database;
        $this->username = $username;
        $this->password = $password;
    }

    public function desconectar() //metodo pra desconectar do banco
    {
        $this->pdo = null;
    }

    function conectar() //metodo para conectar, cria uma conexao com o banco; apache precisa conectar com o mysql e tals; conversar com o banco
    {
        try {
            $this->pdo = new PDO("mysql:host=$this->host;port=$this->port;dbname=$this->database", $this->username, $this->password);  
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return true;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public function executar($query) //nao tenho q me preocupar mt com isso, mas eh pra executar os comandos aq
    {
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
}
