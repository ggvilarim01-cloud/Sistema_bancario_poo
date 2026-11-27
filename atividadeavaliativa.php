<?php

/** 
 * Classe: OperacaoBancariaException
 * Responsável: Geovanna Gomes (RA 2026106090021)
 * Descrição: Exceção customizada para resolver o problema do erro silencioso e seguir a regra de negócios.
 */
class OperacaoBancariaException extends Exception {}

/**
 * Classe: ValorInvalidoException
 * Responsável: Geovanna Gomes (RA 2026106090021)
 * Descrição: ativada quando o valor de saque, depósito ou transferência é zero ou negativo. 
 */
class ValorInvalidoException extends OperacaoBancariaException {}

/**
 * Classe: SaldoInsulficienteException 
 * Responsável: Geovanna Gomes (RA 2026106090021)
 * Descrição: ativada quando não há saldo suficiente para realizar a operação.
 */
class SaldoInsuficienteException extends OperacaoBancariaException {
    public function __construct() {
        parent::__construct("Transação não autorizada: saldo insuficiente!");
    }
}

/**
 * Trait: RastreadorHora
 * Responsável: Geovanna Gomes (RA 2026106090021)
 * Descrição: Bloco de código que registra e informa a data e a hora de diferentes classes sem precisar de herança. 
 */
trait RastreadorHora {
    private ?string $criadoEm = null;

    public function registrarCriacao(): void{
        $this->criadoEm = date('d/m/Y H:i:s');
    }

    public function getCriadoEm(): ?string {
        return $this->criadoEm;
    }
}

/**
 * Classe: Cliente 
 * Responsável: Brena  (RA 20261060900 ) e Geovanna Gomes (RA 2026106090021)
 * Descrição: Dados pessoais do cliente do banco.
 */
class Cliente implements Countable {
    use RastreadorHora;

    private string $nome;
    private readonly string $cpfCnpj;
    private string $endereco;
    private string $telefone;
    private array $contas = [];

    public function __construct(
        string $nome,
        string $cpfCnpj,
        string $endereco,
        string $telefone
    ) {
        $this->nome = $nome;
        $this->cpfCnpj = $cpfCnpj;
        $this->endereco = $endereco;
        $this->telefone = $telefone;
        $this->registrarCriacao();
    }
    public function getNome(): string {
        return $this->nome;
    }
    public function setNome(string $nome): void {
        $this->nome = $nome;
    }
    public function getCpfCnpj(): string {
        return $this->cpfCnpj;
    }
    public function getEndereco(): string {
        return $this->endereco;
    }
    public function setEndereco(string $endereco): void {
        $this->endereco = $endereco;
    }
     public function getTelefone(): string {
        return $this->telefone;
    }
    public function setTelefone(string $telefone): void {
        $this->telefone = $telefone;
    }
    public function adicionarConta(Conta $conta): void {
        $this->contas[] = $conta;
    }
    public function getContas(): array {
        return $this->contas;
    }
    public function count(): int {
        return count($this->contas);
    }
}
/**
 * Classe: Conta
 * Responsável: Hiran (RA 2026106030) e Geovanna (RA 2026106090021)
 * Descrição: classe abstrata que define os atributos e comportamentos da conta bancária.
 */
abstract class Conta {
    use RastreadorHora;

    public const MOEDA = 'R$';
    public const STATUS_ATIVADA = 'Ativada';
    public const STATUS_DESATIVADA = 'Desativada';
    private static int $totalContasCriadas = 0;

    protected readonly string $codigoIspb;
    protected readonly string $agencia;
    protected readonly string $numeroConta;
    protected Cliente $titular;
    protected string $modalidade;
    protected string $status;
    protected float $saldo;
    protected array $extrato = [];

    public function __construct(
        string $codigoIspb,
        string $agencia,
        string $numeroConta,
        Cliente $titular,
        string $modalidade,
        float $saldoInicial = 0.0,
        string $status = self::STATUS_ATIVADA
    ) {
        if ($saldoInicial < 0) {
            throw new ValorInvalidoException("O saldo não pode ser negativo!");
        }
        $this->codigoIspb = $codigoIspb;
        $this->agencia = $agencia;
        $this->numeroConta = $numeroConta;
        $this->titular =$titular;
        $this->modalidade = $modalidade;
        $this->status = $status;
        $this->saldo = $saldoInicial;

        self::$totalContasCriadas++;
        $this->registrarCriacao();

        if($saldoInicial > 0) {
            $this->registrarExtrato("Abertura de conta", $saldoInicial);
        }
    }
    public static function getTotalContasCriadas(): int {
        return self::$totalContasCriadas;
    }
    public function getCodigoIspb(): string{
        return $this->codigoIspb;
    }
    public function getAgencia(): string{
        return $this->agencia;
    }
    public function getNumeroConta(): string{
        return $this->numeroConta;
    }
    public function getTitular(): Cliente {
        return $this->titular;
    }
    public function getModalidade(): string{
        return $this->modalidade;
    }
    public function getStatus(): string{
        return $this->status;
    }
    public function setStatus(string $status): void {
        if ($status !== self::STATUS_ATIVADA && $status !== self::STATUS_DESATIVADA){
            throw new OperacaoBancariaException("Status de conta inválido!");
        }
        $this->status = $status;
    }
    public function getSaldo(): float {
        return $this->saldo;
    }
    public function getExtrato(): array {
        return $this->extrato;
    }
    protected function validarContaAtivada(): void {
        if ($this->status !== self::STATUS_ATIVADA) {
            throw new OperacaoBancariaException("Operação bloqueada: a conta {$this->numeroConta} está {$this->status}.");
        }
    }
    protected function registrarExtrato(string $descricao, float $valor): void {
        $data = date('d/m/Y H:i:s');
        $valorFormatado = number_format($valor, 2,',','.');
        $this->extrato[] = "[$data] $descricao: " . self::MOEDA . " $valorFormatado";
    }
    public function depositar(float $valor): void {
        $this->validarContaAtivada();

        if ($valor <= 0){
            throw new ValorInvalidoException("O valor do depósito deve ser maior que zero.");
        }
        $this->saldo += $valor;
        $this->registrarExtrato("Depósito", $valor);
    }
    public function transferir(Conta $destino, float $valor): void {
        $this->validarContaAtivada();

        if ($this === $destino){
            throw new OperacaoBancariaException("Não é possível transferir para a mesma conta.");
        }
        $this->sacar($valor);
        $destino->depositar($valor);
        $this->registrarExtrato("Transferência enviada para conta {$destino->getNumeroConta()}", $valor);
    }
    abstract public function sacar(float $valor): void;
    abstract public function processarFechamentoMensal(): string;
}
/**
 * Classe: ContaCorrente
 * Responsável: Geovanna Gomes (RA 2026106090021)
 * Descrição:   Especialização de Conta na modalidade Conta Corrente.
 */
class ContaCorrente extends Conta {
    public const TAXA_MANUTENCAO = 10.00;

    public function __construct(
        string $codigoIspb,
        string $agencia,
        string $numeroConta,
        Cliente $titular,
        float $saldoInicial = 0.0,
        private float $limiteChequeEspecial = 300.00
    ) {
        parent::__construct(
            $codigoIspb,
            $agencia,
            $numeroConta,
            $titular,
            "Conta Corrente",
            $saldoInicial
        );
    }
    public function getLimiteChequeEspecial(): float {
        return $this->limiteChequeEspecial;
    }
    public function sacar(float $valor): void {
        $this->validarContaAtivada();

        if($valor <= 0) {
            throw new ValorInvalidoException("O valor do saque deve ser maior que zero.");
        }
        $disponivelTotal = $this->saldo + $this->limiteChequeEspecial;

        if($valor > $disponivelTotal){
            throw new SaldoInsuficienteException();
        }
        $this->saldo -= $valor;
        $this->registrarExtrato("Saque (Conta Corrente)", $valor);
    }
    public function processarFechamentoMensal(): string {
        $this->validarContaAtivada();
        $this->saldo -= self::TAXA_MANUTENCAO;
        $this->registrarExtrato("Tarifa mensal de manutenção", self::TAXA_MANUTENCAO);
        return "Tarifa de " . self::MOEDA . " " . number_format(self::TAXA_MANUTENCAO, 2, ',','.') . " debitada";
    }
}
/**
 * Classe: ContaPoupanca
 * Responsável: Geovanna Gomes (RA 2026106090021)
 * Descrição: Especialização de Conta na modalidade Conta Poupança.
 */
class ContaPoupanca extends Conta {
    public const TAXA_RENDIMENTO = 0.005;

    public function __construct(
        string $codigoIspb,
        string $agencia,
        string $numeroConta,
        Cliente $titular,
        float $saldoInicial = 0.0
    ) {
        parent::__construct(
            $codigoIspb,
            $agencia,
            $numeroConta,
            $titular,
            "Conta Poupança",
            $saldoInicial
        );
    }
    public function sacar(float $valor): void {
        $this->validarContaAtivada();

        if($valor <= 0){
            throw new ValorInvalidoException("O valor do saque deve ser maior que zero.");
        }
        if($valor > $this->saldo){
            throw new SaldoInsuficienteException();
        }
        $this->saldo -= $valor;
        $this->registrarExtrato("Saque (Conta Poupança)", $valor);
    }
    public function processarFechamentoMensal(): string {
        $this->validarContaAtivada();

        if($this->saldo <= 0){
            return "Sem saldo para rendimento!";
        }
        $rendimento = $this->saldo * self::TAXA_RENDIMENTO;
        $this->saldo += $rendimento;
        $this->registrarExtrato("Rendimento mensal (0,5%)", $rendimento);
        return "Rendimento de " . self::MOEDA . " " . number_format($rendimento, 2, ',', '.') . " creditado";
    }
}
/**
 * Classe: ContaFactory
 * Responsável: Geovanna Gomes (RA 2026106090021)
 * Descrição: Padrão de projeto Factory, centraliza a criação de ContaCorrente e ContaPoupança.
 */
class ContaFactory {
    public static function criar(
        string $tipo,
        string $codigoIspb,
        string $agencia,
        string $numeroConta,
        Cliente $titular,
        float $saldoInicial = 0.0
    ): Conta {
        return match (strtolower($tipo)) {
            'corrente' => new ContaCorrente($codigoIspb, $agencia, $numeroConta, $titular, $saldoInicial),
            'poupanca' => new ContaPoupanca($codigoIspb, $agencia, $numeroConta, $titular, $saldoInicial),
            default => throw new OperacaoBancariaException("Modalidade de conta inválida: $tipo"),
        };
    }
}
/**
 * Criação de Clientes 
 */
$cliente1 = new Cliente(
    "Fernando Henrique",
    "098.756.463-00",
    "Av. Calama, 4985, bairro Flodoaldo Pontes Pinto, Porto Velho/RO",
    "(69) 9 9395-2438"
);

$cliente2 = new Cliente(
    "Grano e vino",
    "14.576.209/0001-67",
    "Av. Sete de setembro, 2698, bairro nossa senhora das graças, Porto Velho/RO",
    "(69) 9 0739-6854"
);

$ccFernando = ContaFactory::criar('corrente','00000000', '0001', '1001-1', $cliente1, 1500.00);
$cpFernando = ContaFactory::criar('poupanca','00000000', '0001', '1001-2', $cliente1, 3600.00);
$ccEmpresa = ContaFactory::criar('corrente','00000000', '0002', '2001-1', $cliente2, 5000.00);

$cliente1->adicionarConta($ccFernando);
$cliente1->adicionarConta($cpFernando);
$cliente2->adicionarConta($ccEmpresa);

$contasCadastras = [$ccFernando, $cpFernando, $ccEmpresa];
$logsOperacoes = [];

/**
 * Operações
 */
$ccFernando->depositar(350.00);
$ccFernando->sacar(1700.00); 
$cpFernando->transferir($ccEmpresa, 200.00);

try {
    $cpFernando->sacar(4000.00);
}
catch (SaldoInsuficienteException $e) {
    $logsOperacoes[] = $e->getMessage();
}

try {
    $ccEmpresa->depositar(-50.00);
}
catch (ValorInvalidoException $e) {
    $logsOperacoes[] = $e->getMessage();
}

$resultadosFechamento = [];
foreach ($contasCadastras as $conta) {
    $msg = $conta->processarFechamentoMensal();
    $resultadosFechamento[] = "{$conta->getTitular()->getNome()} ({$conta->getModalidade()} - Ag. {$conta->getAgencia()} / CC {$conta->getNumeroConta()}): $msg";
}
$clientes = [$cliente1, $cliente2];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sistema Bancário Multiconta - POO</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f6f8; color: #333; }
        .card { background: #fff; border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alerta { background: #fadbd8; border-left: 4px solid #c0392b; padding: 10px; margin-bottom: 10px; }
        .info { background: #d5f5e3; border-left: 4px solid #27ae60; padding: 10px; margin-bottom: 10px; }
        .dados-grid { background: #eef2f5; padding: 10px; border-radius: 4px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #bbb; padding: 8px; text-align: left; }
        th { background: #2c3e50; color: #fff; }
    </style>
</head>
<body>
    <h1>Sistema Bancário Multiconta </h1>
    <p><strong>Total de contas no sistema:</strong> <?= Conta::getTotalContasCriadas() ?></p>

    <div class="card">
        <h2>Fechamento Mensal </h2>
        <?php foreach ($resultadosFechamento as $res): ?>
            <div class="info"><?= htmlspecialchars($res) ?></div>
        <?php endforeach; ?>
    </div>

    <?php foreach ($clientes as $cli): ?>
        <div class="card">
            <h2>Cliente: <?= htmlspecialchars($cli->getNome()) ?></h2>
            <div class="dados-grid">
                <strong>CPF/CNPJ:</strong> <?= htmlspecialchars($cli->getCpfCnpj()) ?> |
                <strong>Telefone:</strong> <?= htmlspecialchars($cli->getTelefone()) ?> |
                <strong>Endereço:</strong> <?= htmlspecialchars($cli->getEndereco()) ?><br>
                <small>Cadastrado em: <?= $cli->getCriadoEm() ?> | Total de contas: <?= count($cli) ?></small>
            </div>

            <?php foreach ($cli->getContas() as $conta): ?>
                <h3><?= htmlspecialchars($conta->getModalidade()) ?> — Status: <?= htmlspecialchars($conta->getStatus()) ?></h3>
                <p>
                    <strong>Código ISPB:</strong> <?= htmlspecialchars($conta->getCodigoIspb()) ?> |
                    <strong>Agência:</strong> <?= htmlspecialchars($conta->getAgencia()) ?> |
                    <strong>Número da Conta:</strong> <?= htmlspecialchars($conta->getNumeroConta()) ?> |
                    <strong>Saldo Atual:</strong> R$ <?= number_format($conta->getSaldo(), 2, ',', '.') ?>
                </p>

                <table>
                    <tr><th>Histórico de Movimentações (Extrato)</th></tr>
                    <?php foreach ($conta->getExtrato() as $linha): ?>
                        <tr><td><?= htmlspecialchars($linha) ?></td></tr>
                    <?php endforeach; ?>
                </table>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</body>
</html>




