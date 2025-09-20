<?php

namespace Homework_Bonus\Loans;

use DateInterval;

require_once "vendor/autoload.php";
class Loan
{
    private string $name;
    private float $CapitalAmount;
    private float $AnnualInterest;
    private int $Period;

    public function __construct(
        string $name,
        float $CapitalAmount,
        float $AnnualInterest,
        int $Period
    ) {
        $this->name = $name;
        $this->CapitalAmount = $CapitalAmount;
        $this->AnnualInterest = $AnnualInterest;
        $this->Period = $Period;
    }
    public function toString(): string
    {
        $dictionary = [
            "name" => $this->name,
            "CapitalAmount" => $this->CapitalAmount,
            "AnnualInterest" => $this->AnnualInterest,
            "Period" => $this->Period
        ];

        return json_encode($dictionary, JSON_PRETTY_PRINT);
    }
}
