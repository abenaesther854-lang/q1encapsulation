<?php
// Name: Esther Dankwah Boajoe
// Student ID: 22493519
// Question 1: Encapsulation
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function result(bool $ok): string
{
    return $ok ? 'added' : 'rejected';
}

$record = new StudentRecord('10987654', '  Ama Mensah  ');
echo "Record: {$record->studentId}, {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n";

echo "-- Valid scores --\n";
echo 'DCIT 201: ' . result($record->addScore('DCIT 201', 85)) . "\n";
echo 'DCIT 203: ' . result($record->addScore('DCIT 203', 77)) . "\n";
echo 'MATH 223: ' . result($record->addScore('MATH 223', 64.5)) . "\n";
echo 'STAT 111: ' . result($record->addScore('STAT 111', 44)) . "\n";

echo "-- Invalid scores --\n";
echo 'Score 105: ' . result($record->addScore('DCIT 205', 105)) . "\n";
echo 'Score -1: ' . result($record->addScore('DCIT 205', -1)) . "\n";
echo 'Duplicate DCIT 201: ' . result($record->addScore('DCIT 201', 90)) . "\n";
echo 'Code dcit201: ' . result($record->addScore('dcit201', 70)) . "\n";

echo "-- Results --\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111', 'DCIT 205'] as $code) {
    echo "{$code}: {$record->getGrade($code)}\n";
}

echo "-- Protection --\n";
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    new StudentRecord('12345', 'Kofi Boateng');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}