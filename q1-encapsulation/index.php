<?php
// Name: Maron Kabukuor Amenyah
// Student ID: 22487509
// Question: 1

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

// Turns true/false into words, because echo prints false as nothing
function result(bool $ok): string
{
    return $ok ? 'added' : 'rejected';
}

$student = new StudentRecord('22487509', 'Maron Kabukuor Amenyah');
echo "Student: {$student->getName()} ({$student->studentId})\n";
echo "Average with no scores: {$student->getAverage()}\n";

echo "DCIT 201, 82: " . result($student->addScore('DCIT 201', 82)) . "\n";
echo "DCIT 203, 67.5: " . result($student->addScore('DCIT 203', 67.5)) . "\n";
echo "DCIT 211, 74: " . result($student->addScore('DCIT 211', 74)) . "\n";

echo "DCIT 207, 105 (above 100): " . result($student->addScore('DCIT 207', 105)) . "\n";
echo "DCIT 207, 58: " . result($student->addScore('DCIT 207', 58)) . "\n";
echo "DCIT 201 again (duplicate): " . result($student->addScore('DCIT 201', 90)) . "\n";
echo "dcit203 (bad format): " . result($student->addScore('dcit203', 70)) . "\n";

echo "Courses: {$student->getCourseCount()}\n";
echo "Average: {$student->getAverage()}\n";
echo "Score for DCIT 203: {$student->getScore('DCIT 203')}\n";
echo "Grade for DCIT 201: {$student->getGrade('DCIT 201')}\n";
echo "Grade for DCIT 203: {$student->getGrade('DCIT 203')}\n";
echo "Grade for DCIT 211: {$student->getGrade('DCIT 211')}\n";
echo "Grade for DCIT 207: {$student->getGrade('DCIT 207')}\n";
echo "Grade for DCIT 205 (not added): {$student->getGrade('DCIT 205')}\n";

try {
    new StudentRecord('123', 'Selorm Agbeko');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    print_r($student->scores);
} catch (Error $e) {
    echo "Reading scores: {$e->getMessage()}\n";
}

try {
    $student->studentId = '99999999';
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}\n";
}