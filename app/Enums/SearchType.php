<?php

namespace App\Enums;

enum SearchType: string
{
    case Attribute = 'ATTRIBUTE';
    case Semantic = 'SEMANTIC';
    case Hybrid = 'HYBRID';
}
