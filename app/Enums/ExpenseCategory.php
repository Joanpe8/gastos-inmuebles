<?php

namespace App\Enums;

enum ExpenseCategory: string
{
    case IBI = 'IBI';
    case COMMUNITY = 'comunidad';
    case INSURANCE = 'seguro';
    case REPAIRS = 'reparaciones';
    case UTILITIES = 'suministros';
    case MORTGAGE_INTEREST = 'intereses de hipoteca';
}
