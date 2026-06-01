<?php
declare(strict_types=1);

final class Ticket
{
    public function __construct(
        public readonly Voorstelling $voorstelling,
        public readonly string $naam,
        public readonly int $ticketnummer,
    ) {
    }

    public function getPrijs(): float
    {
        return $this->voorstelling->ticketprijs;
    }

    public function getBevestiging(): string
    {
        return 'Ticket #' . $this->ticketnummer . ' | ' . $this->voorstelling->film->titel . ' | ' . $this->voorstelling->zaal->getZaalnaam() . ' | ' . $this->voorstelling->datum . ' ' . $this->voorstelling->tijd . ' | EUR ' . number_format($this->getPrijs(), 2, '.', '') . ' | Op naam van: ' . $this->naam;
    }
}
