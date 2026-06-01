<?php
declare(strict_types=1);

final class Voorstelling
{
    /** @var Ticket[] */
    private array $tickets = [];

    public function __construct(
        public readonly Film $film,
        public readonly Zaal $zaal,
        public readonly string $datum,
        public readonly string $tijd,
        public readonly float $ticketprijs,
    ) {
    }

    public function verkoopTicket(string $naam): Ticket
    {
        if ($this->isVol()) {
            throw new RuntimeException('Zaal is vol — geen tickets meer beschikbaar.');
        }

        $ticket = new Ticket($this, $naam, $this->getTicketAantal() + 1);
        $this->tickets[] = $ticket;

        return $ticket;
    }

    public function getResterendePlaatsen(): int
    {
        return $this->zaal->aantalStoelen - $this->getTicketAantal();
    }

    public function isVol(): bool
    {
        return $this->getResterendePlaatsen() <= 0;
    }

    public function getInkomsten(): float
    {
        return $this->getTicketAantal() * $this->ticketprijs;
    }

    public function getTicketAantal(): int
    {
        return count($this->tickets);
    }
}
