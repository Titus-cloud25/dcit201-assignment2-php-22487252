<?php
// Name: Titus Kwesi Hemeng | Student ID: 22487252
declare(strict_types=1);

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (preg_match('/^0\d{9}$/', $phone) !== 1) {
            throw new InvalidArgumentException('Phone must be 10 digits and start with 0.');
        }
    }
    public function getName(): string { return 'Mobile Money (' . $this->network->value . ', ' . $this->phone . ')'; }
    public function getFee(float $amount): float { return round($amount * 0.01, 2); }
}

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber) {}
    public function getName(): string { return 'Card ending ' . substr($this->cardNumber, -4); }
    public function getFee(float $amount): float { return round($amount * 0.025, 2); }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string { return 'Cash'; }
    public function getFee(float $amount): float { return 0.0; }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}
    public function getName(): string { return 'Bank Transfer (' . $this->bankName . ')'; }
    public function getFee(float $amount): float { return 3.50; }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    return sprintf('%s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f',
        $method->getName(), $amount, $fee, $amount + $fee);
}

$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567812345678'),
    new CashPayment(),
    new BankTransfer('Ghana Bank'),
];
$feeTotal = 0.0;
foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . PHP_EOL;
    $feeTotal += $payment->getFee(200.00);
}
echo 'Total fees: GHS ' . number_format($feeTotal, 2) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $error) {
    echo 'Invalid mobile money number rejected: ' . $error->getMessage() . PHP_EOL;
}
