<?php
// Name: Titus Kwesi Hemeng | Student ID: 22487252
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('12345678', 'Ama Mensah');
echo 'Student: ' . $record->getName() . ' (' . $record->studentId . ')' . PHP_EOL;
echo 'Add DCIT 201: ' . ($record->addScore('DCIT 201', 82.5) ? 'accepted' : 'rejected') . PHP_EOL;
echo 'Add DCIT 202: ' . ($record->addScore('DCIT 202', 74.0) ? 'accepted' : 'rejected') . PHP_EOL;
echo 'Above 100: ' . ($record->addScore('DCIT 203', 101.0) ? 'accepted' : 'rejected') . PHP_EOL;
echo 'Duplicate DCIT 201: ' . ($record->addScore('DCIT 201', 90.0) ? 'accepted' : 'rejected') . PHP_EOL;
echo 'Bad course code: ' . ($record->addScore('dcit201', 60.0) ? 'accepted' : 'rejected') . PHP_EOL;
echo 'Average: ' . number_format($record->getAverage(), 2) . PHP_EOL;
echo 'DCIT 201 grade: ' . $record->getGrade('DCIT 201') . PHP_EOL;
echo 'DCIT 202 grade: ' . $record->getGrade('DCIT 202') . PHP_EOL;
echo 'Missing course grade: ' . $record->getGrade('DCIT 299') . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo 'Empty name rejected: ' . $error->getMessage() . PHP_EOL;
}

try {
    $record->scores['DCIT 204'] = 99.0;
} catch (Throwable $error) {
    echo 'Outside score access rejected: ' . $error::class . PHP_EOL;
}

try {
    $record->studentId = '87654321';
} catch (Throwable $error) {
    echo 'Student ID change rejected: ' . $error::class . PHP_EOL;
}
