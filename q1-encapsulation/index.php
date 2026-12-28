<?php
// Name: Letsukuma Michael Seyram | Student ID: 22494047 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22494047', '  Letsukuma Michael Seyram  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n\n";

$tests = [
    ['DCIT 201', 85],
    ['MATH 126', 72.5],
    ['STAT 111', 64],
    ['UGRC 150', 105],  // above 100
    ['DCIT 201', 90],   // duplicate
    ['dcit201', 70],    // badly formatted
];

foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

echo "\nCourses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";

foreach (['DCIT 201', 'MATH 126', 'STAT 111', 'UGRC 110'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}
echo "\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Outside access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}\n";
}