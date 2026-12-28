<?php
// Name: Maron Kabukuor Amenyah
// Student ID: 22487509
// Question: 4

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}