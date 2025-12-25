<?php

require_once 'vendor/autoload.php';

use user\work8\BankAccount;
use user\work8\InvalidAmountException;
use user\work8\InsufficientFundsException;

try {
    $initialBalance = readline("Введите баланс: \n");
    $acc = new BankAccount($initialBalance);
    echo "Баланс : "  . $acc->getBalance() . "\n";

    $dep = readline("Введите додеп: \n");
    $acc->deposit($dep);
    echo "Баланс : " . $acc->getBalance() . "\n";

    $s = readline("Сумма снятия: \n");
    $acc->withdraw($s);
    echo "Баланс : " . $acc->getBalance() . "\n";
} catch (InvalidAmountException $a) {
    echo "ошибка: " . $a->getMessage() . "\n";
} catch (InsufficientFundsException $a) {
    echo "ошибка: " . $a->getMessage() . "\n";
}