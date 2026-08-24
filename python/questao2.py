from questao1 import Lista

lista = Lista()

print("Inserindo elementos na lista...")
lista.Inserir(5, 50)
lista.Inserir(1, 10)
lista.Inserir(3, 30)
lista.Inserir(4, 40)
lista.Inserir(2, 20)

print("Lista ordenada (mostrarALL):")
for v1, v2 in lista.mostrarALL():
    print(f"  ({v1}, {v2})")

print(f"\nTamanho da lista: {lista.Tamanho()}")

print(f"\nExiste (3, 30)? {'sim' if lista.Existe(3, 30) else 'nao'}")
print(f"Existe (99, 99)? {'sim' if lista.Existe(99, 99) else 'nao'}")

no_buscado = lista.Buscar(4)
if no_buscado is not None:
    v1, v2 = lista.ObterValor(no_buscado)
    print(f"\nBuscar(4) encontrou o no ({v1}, {v2})")

    proximo = lista.ObterProximo(no_buscado)
    if proximo is not None:
        pv1, pv2 = lista.ObterValor(proximo)
        print(f"Proximo no apos (4, 40) e ({pv1}, {pv2})")

    lista.AlterarNo(no_buscado, 4, 400)
    print("No (4, 40) alterado para (4, 400)")

print("\nLista apos alteracao:")
for v1, v2 in lista.mostrarALL():
    print(f"  ({v1}, {v2})")

print("\nExcluindo o no com valor1 = 1...")
lista.Excluir(1)

print("\nLista final:")
for v1, v2 in lista.mostrarALL():
    print(f"  ({v1}, {v2})")

print(f"\nTamanho final da lista: {lista.Tamanho()}")
