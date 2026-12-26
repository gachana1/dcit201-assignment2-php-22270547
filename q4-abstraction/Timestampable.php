<?php
// Name: Achana Godfred, Student ID: 22270547, Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}