<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Creator = 'creator';
    case Reader = 'reader';
}
