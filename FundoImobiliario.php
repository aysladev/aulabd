<?php
class FundoImobiliario
{
    private $id; //nao precisa do id no construtor pq ele ta com auto increment
    private $nome;
    private $ticker;
    private $valor;
    private $quantidade;
    private $data;

    public function __construct($nome, $ticker, $valor, $quantidade, $data)
    {
        $this->nome = $nome;
        $this->ticker = $ticker;
        $this->valor = $valor;
        $this->quantidade = $quantidade;
        $this->data = $data;
    }

    public function getId()
    {
        return $this->id;
    }


    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }


    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;

        return $this;
    }


    public function getTicker()
    {
        return $this->ticker;
    }


    public function setTicker($ticker)
    {
        $this->ticker = $ticker;

        return $this;
    }


    public function getValor()
    {
        return $this->valor;
    }



    public function setValor($valor)
    {
        $this->valor = $valor;

        return $this;
    }


    public function getQuantidade()
    {
        return $this->quantidade;
    }


    public function setQuantidade($quantidade)
    {
        $this->quantidade = $quantidade;

        return $this;
    }

    public function getData()
    {
        return $this->data;
    }

    public function setData($data)
    {
        $this->data = $data;

        return $this;
    }
}
