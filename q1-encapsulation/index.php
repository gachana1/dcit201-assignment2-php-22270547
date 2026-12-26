<?php
// Name: Achana Godfred, Student ID: 22270547, Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ": " . ($result ? "added" : "rejected") . PHP_EOL;
}

$record = new StudentRecord("22270547", "Achana Godfred");

show("DCIT 201, 85", $record->addScore("DCIT 201", 85));
show("DCIT 203, 72", $record->addScore("DCIT 203", 72));
show("MATH 223, 47", $record->addScore("MATH 223", 47));
show("UGRC 210, 150", $record->addScore("UGRC 210", 150));
show("DCIT 201 again", $record->addScore("DCIT 201", 60));
show("dcit205 (bad code)", $record->addScore("dcit205", 70));

echo "Courses: " . $record->getCourseCount() . PHP_EOL;
echo "Average: " . $record->getAverage() . PHP_EOL;

foreach (["DCIT 201", "DCIT 203", "MATH 223", "UGRC 210"] as $course) {
    echo "Grade for $course: " . $record->getGrade($course) . PHP_EOL;
}

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = "11111111";
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}