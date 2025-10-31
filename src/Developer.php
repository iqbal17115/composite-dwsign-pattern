<?php
namespace App\Composite;

class Developer implements Employee
{
    private string $name;
    private string $position;

    public function __construct(string $name, string $position)
    {
        $this->name = $name;
        $this->position = $position;
    }

    public function showDetails(): void
    {
        echo "Developer: {$this->name}, Position: {$this->position}\n";
    }
}
