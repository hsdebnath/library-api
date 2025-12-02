<?php

namespace App\Enums;

enum RentalStatus: string
{
    case Active = 'active';
    case Extended = 'extended';
    case Completed = 'completed';
    case Overdue = 'overdue';
}
