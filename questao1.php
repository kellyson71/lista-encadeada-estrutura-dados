<?php

class No
{
    public int $valor1;
    public int $valor2;
    public ?No $proximo;

    public function __construct(int $valor1, int $valor2, ?No $proximo = null)
    {
        $this->valor1 = $valor1;
        $this->valor2 = $valor2;
        $this->proximo = $proximo;
    }

    public function __destruct()
    {
        $this->proximo = null;
    }
}

class Lista
{
    private ?No $cabeca;

    public function __construct()
    {
        $this->cabeca = null;
    }

    public function ObterProximo(No $no): ?No
    {
        return $no->proximo;
    }

    public function ObterValor(No $no): array
    {
        return [$no->valor1, $no->valor2];
    }

    public function AlterarNo(No $no, int $valor1, int $valor2): void
    {
        $no->valor1 = $valor1;
        $no->valor2 = $valor2;
    }

    public function Tamanho(): int
    {
        $contador = 0;
        $atual = $this->cabeca;
        while ($atual !== null) {
            $contador++;
            $atual = $atual->proximo;
        }
        return $contador;
    }

    public function Existe(int $valor1, int $valor2): bool
    {
        $atual = $this->cabeca;
        while ($atual !== null) {
            if ($atual->valor1 === $valor1 && $atual->valor2 === $valor2) {
                return true;
            }
            $atual = $atual->proximo;
        }
        return false;
    }

    public function mostrarALL(): array
    {
        $elementos = [];
        $atual = $this->cabeca;
        while ($atual !== null) {
            $elementos[] = [$atual->valor1, $atual->valor2];
            $atual = $atual->proximo;
        }
        return $elementos;
    }

    public function Buscar(int $valor1): ?No
    {
        $atual = $this->cabeca;
        while ($atual !== null) {
            if ($atual->valor1 === $valor1) {
                return $atual;
            }
            $atual = $atual->proximo;
        }
        return null;
    }

    public function Inserir(int $valor1, int $valor2): void
    {
        $novoNo = new No($valor1, $valor2);

        if ($this->cabeca === null || $valor1 <= $this->cabeca->valor1) {
            $novoNo->proximo = $this->cabeca;
            $this->cabeca = $novoNo;
            return;
        }

        $atual = $this->cabeca;
        while ($atual->proximo !== null && $atual->proximo->valor1 < $valor1) {
            $atual = $atual->proximo;
        }
        $novoNo->proximo = $atual->proximo;
        $atual->proximo = $novoNo;
    }

    public function Excluir(int $valor1): bool
    {
        if ($this->cabeca === null) {
            return false;
        }

        if ($this->cabeca->valor1 === $valor1) {
            $this->cabeca = $this->cabeca->proximo;
            return true;
        }

        $atual = $this->cabeca;
        while ($atual->proximo !== null && $atual->proximo->valor1 !== $valor1) {
            $atual = $atual->proximo;
        }

        if ($atual->proximo === null) {
            return false;
        }

        $atual->proximo = $atual->proximo->proximo;
        return true;
    }

    public function __destruct()
    {
        $this->cabeca = null;
    }
}
