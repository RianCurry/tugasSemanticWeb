<?php

namespace App\Enums;

enum MembershipRole: string
{
    case Head = 'HEAD';
    case Spouse = 'SPOUSE';
    case Child = 'CHILD';
    case Dependent = 'DEPENDENT';
}
