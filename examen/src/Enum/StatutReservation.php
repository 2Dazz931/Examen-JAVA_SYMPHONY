<?php

declare(strict_types=1);

namespace App\Enum;

enum StatutReservation: string
{
    case EN_ATTENTE = 'en_attente';
    case CONFIRMEE = 'confirmee';
    case RENDUE = 'rendue';
}
