<?php
// Name: Maron Kabukuor Amenyah
// Student ID: 22487509
// Question: 4

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}