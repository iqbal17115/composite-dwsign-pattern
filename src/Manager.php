<?php
namespace App\Composite;

class Manager implements Employee
{
    private string $name;
    private string $position;
    private array $subordinates = [];

    public function __construct(string $name, string $position)
    {
        $this->name = $name;
        $this->position = $position;
    }

    public function add(Employee $employee): void
    {
        $this->subordinates[] = $employee;
    }

    public function remove(Employee $employee): void
    {
        $this->subordinates = array_filter(
            $this->subordinates,
            fn($e) => $e !== $employee
        );
    }

    public function showDetails(): void
    {
        echo "Manager: {$this->name}, Position: {$this->position}\n";
        foreach ($this->subordinates as $subordinate) {
            $subordinate->showDetails();
        }
    }
}
