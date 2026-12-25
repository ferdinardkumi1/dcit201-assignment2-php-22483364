<?php
// Name: Abofour Ferdinard Kumi
// Student ID: 22483364
// Question 1: Encapsulation

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('22483364', '  Ama Mensah  ');
echo "Record for {$student->getName()} ({$student->studentId})\n";
echo "Average with no scores: {$student->getAverage()}\n";

$tests = [
    ['DCIT 201', 85], ['MATH 121', 72], ['UGRC 110', 64.5],
    ['DCIT 203', 105], ['DCIT 201', 90], ['dcit201', 50],
];
foreach ($tests as [$code, $score]) {
    $result = $student->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code $score: $result\n";
}

echo "Score for DCIT 201: {$student->getScore('DCIT 201')}\n";
echo "Courses: {$student->getCourseCount()}\n";
echo "Average: {$student->getAverage()}\n";

foreach (['DCIT 201', 'MATH 121', 'UGRC 110', 'STAT 111'] as $code) {
    echo "Grade for $code: {$student->getGrade($code)}\n";
}

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    print_r($student->scores);
} catch (Error $e) {
    echo "Outside access: {$e->getMessage()}\n";
}

try {
    $student->studentId = '11111111';
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}\n";
}