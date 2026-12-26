<?php
// Name: Achana Godfred, Student ID: 22270547, Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}