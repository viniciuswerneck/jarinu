<?php

namespace App\Enums;

enum BusinessStatus: string
{
    case PUBLISHED = 'published';
    case DRAFT = 'draft';
    case REJECTED = 'rejected';
}
