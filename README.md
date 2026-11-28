Simulador de sistema Bancário

O sistema é um simulador bancário em PHP, criado para aplicar na prática os conceitos de Programação Orientada a Objetos estudados na disciplina de Programação Orientada a Objeto. O projeto permite cadastrar clientes e vincular diferentes contas bancárias a cada titular, utilizando uma classe abstrata Conta como base para as subclasses ContaCorrente e ContaPoupanca. Cada tipo de conta possui suas próprias regras de negócio aplicadas via polimorfismo, a conta corrente trabalha com limite de cheque especial e tarifa mensal de manutenção, enquanto a poupança bloqueia saldo negativo e aplica rendimento mensal. O sistema também realiza operações de depósito, saque, transferência e emissão de extrato detalhado com registro de data e hora, além de contar com encapsulamento dos atributos, tratamento de erros por meio de exceções customizadas e o padrão Factory para centralizar a criação das contas.

O que foi usado no código:
1. Classe Abstrata -> Na Classe Conta.
2. Herança (subclasse) -> ContaCorrente e ContaPoupanca herdaram extends da Classe Conta.
3. Polimorfismo -> Os métodos sacar() e processarFechamentoMensal() funcionam de forma diferente dependendo do tipo de conta dentro do foreach.
4. Encapsulamento -> Os atributos estão como private ou protected e foi usado getters e setters em Cliente e Conta para proteger os dados.
5. Exceções customizadas -> Foi criado OperacaoBancariaException, ValorInvalidoException e SaldoInsuficienteException para tratar erros com try/catch sem quebrar a página.
6. Constantes -> Foram usadas as constantes MOEDA, STATUS_ATIVADA E TAXA_MANUTENCAO.
7. Trait -> foi criada a trait RastreadorHora para salvar a data e a hora de criação tanto para Cliente quanto para Conta sem repetir código.
8. Padrão Factory -> Foi implementada a ContaFactory para centralizar e facilitar a criação das contas.

AUTORIA POR INTEGRANTE:
- [Geovanna Gomes - 2026106090021] responsável por [Exceções(OperacaoBancariaException, ValorInvalidoException, SaldoInsuficienteException), Trait RastreadorHora, as classes (ContaCorrente, ContaPoupanca, ContaFactory) e ajudou na estrutura das Classes Cliente e Conta]
- [Hiran Wyllyns - 2026106090030]: responsável por [Classe Cliente]
- [Brena Camilli - 2026106090003]: responsável por [Classe abstrata Conta]




   
