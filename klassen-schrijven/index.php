<?php

class Student {

public string $naam;

public int $studentennummer;

public string $cohort;

public DateTime $geboortendatum;

function __construct(string $naam, int $studentennummer, string $cohort, DateTime $geboortendatum)
{
   $this->naam = $naam;
   $this->studentennummer = $studentennummer;
   $this->cohort = $cohort;
   $this->geboortendatum = $geboortendatum;
}

public function berekenleeftijd() :int {
    $now = new DateTime();
    if (!($this->geboortendatum instanceof DateTime)) {
        return 0;
    }
    // Als geboortedatum in de toekomst ligt, geef 0 terug
    if ($this->geboortendatum > $now) {
        return 0;
    }
    $diff = $now->diff($this->geboortendatum);
    return (int) $diff->y;
}
}

$jesse = new Student("Jesse",123456,"c2025", new DateTime ("19-01-2009"));

var_dump($jesse->geboortendatum);
