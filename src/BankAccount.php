<?php

namespace user\work8;

use user\work8\InvalidAmountException;
use user\work8\InsufficientFundsException;


class BankAccount
{
    private float $balance;
    public function __construct(float $initialBalance)
    {
        if ($initialBalance < 0) {
            throw new InvalidAmountException("Начальный баланс не может быть отрицательный");
        }
        $this->balance = $initialBalance;
    }
    public function getBalance(): float
    {
        return $this->balance;
    }
    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidAmountException("Сумма не может быть отрицательной");
        }
        $this->balance += $amount;
    }
    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidAmountException("Сумма не может быть отрицательной. ");
        }
        if ($amount > $this->balance) {
            throw new InsufficientFundsException("Сумма снятия превышает {$amount}, можно снять {$this->balance}");
        }
        $this->balance -= $amount;
    }
}