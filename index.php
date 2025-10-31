<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Composite\Developer;
use App\Composite\Manager;

// Create developers
$dev1 = new Developer("Iqbal", "Backend Developer");
$dev2 = new Developer("Sohel", "Frontend Developer");

// Create a manager and add developers
$manager1 = new Manager("Rupom", "Team Lead");
$manager1->add($dev1);
$manager1->add($dev2);

// Create general manager and add the team lead
$generalManager = new Manager("Saiful", "Project Manager");
$generalManager->add($manager1);

// Display the full hierarchy
$generalManager->showDetails();
