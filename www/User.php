<?php 

Class User {

    public function __construct(
        public $name, 
        public $balance
    ) {}

    public function getBalance(): int
    {
        return $this->balance;
    }

    public function debit(int $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Invalid amount');
        }

        if ($this->balance < $amount) {
            throw new InsufficientFundsException("Insufficient funds for user: {$this->name}");
        }

        $this->balance -= $amount;
    }

    public function credit(int $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Invalid amount');
        }

        $this->balance += $amount;
    }
}