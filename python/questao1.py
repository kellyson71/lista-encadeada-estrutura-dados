class No:
    def __init__(self, valor1: int, valor2: int, proximo: "No | None" = None):
        self.valor1 = valor1
        self.valor2 = valor2
        self.proximo = proximo

    def __del__(self):
        self.proximo = None


class Lista:
    def __init__(self):
        self.cabeca: "No | None" = None

    def ObterProximo(self, no: No) -> "No | None":
        return no.proximo

    def ObterValor(self, no: No) -> tuple[int, int]:
        return (no.valor1, no.valor2)

    def AlterarNo(self, no: No, valor1: int, valor2: int) -> None:
        no.valor1 = valor1
        no.valor2 = valor2

    def Tamanho(self) -> int:
        contador = 0
        atual = self.cabeca
        while atual is not None:
            contador += 1
            atual = atual.proximo
        return contador

    def Existe(self, valor1: int, valor2: int) -> bool:
        atual = self.cabeca
        while atual is not None:
            if atual.valor1 == valor1 and atual.valor2 == valor2:
                return True
            atual = atual.proximo
        return False

    def mostrarALL(self) -> list[tuple[int, int]]:
        elementos = []
        atual = self.cabeca
        while atual is not None:
            elementos.append((atual.valor1, atual.valor2))
            atual = atual.proximo
        return elementos

    def Buscar(self, valor1: int) -> "No | None":
        atual = self.cabeca
        while atual is not None:
            if atual.valor1 == valor1:
                return atual
            atual = atual.proximo
        return None

    def Inserir(self, valor1: int, valor2: int) -> None:
        novo_no = No(valor1, valor2)

        if self.cabeca is None or valor1 <= self.cabeca.valor1:
            novo_no.proximo = self.cabeca
            self.cabeca = novo_no
            return

        atual = self.cabeca
        while atual.proximo is not None and atual.proximo.valor1 < valor1:
            atual = atual.proximo
        novo_no.proximo = atual.proximo
        atual.proximo = novo_no

    def Excluir(self, valor1: int) -> bool:
        if self.cabeca is None:
            return False

        if self.cabeca.valor1 == valor1:
            self.cabeca = self.cabeca.proximo
            return True

        atual = self.cabeca
        while atual.proximo is not None and atual.proximo.valor1 != valor1:
            atual = atual.proximo

        if atual.proximo is None:
            return False

        atual.proximo = atual.proximo.proximo
        return True

    def __del__(self):
        self.cabeca = None
