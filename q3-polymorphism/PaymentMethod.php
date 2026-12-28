<?php
// Name: Letsukuma Michael Seyram | Student ID: 22494047 | Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}