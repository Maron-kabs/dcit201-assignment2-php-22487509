<?php
// Name: Maron Kabukuor Amenyah
// Student ID: 22487509
// Question: 3

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}