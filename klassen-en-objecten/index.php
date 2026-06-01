<?php

class Student {
public int $studentnummer;

public string $name;

public string $cohort;

public DateTime $dateofbirth;

public int $length;

public function getAge() : int {
    $currentDate = new DateTime();

    $difference = $currentDate->diff($this->dateofbirth);
    $currentYear = $difference->y;
    return $currentYear;
    }
}

$yannick = new Student();
$yannick->name = "Yannick";
$yannick->studentnummer = 123456;
$yannick->dateofbirth = new DateTime("24-12-2007");

echo '<pre>';
    var_dump($yannick);
echo '</pre>';

echo $yannick->getAge();