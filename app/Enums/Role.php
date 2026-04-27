<?php

namespace App\Enums;

enum Role: string
{
    case Guest  = 'guest';
    case Member = 'member';
    case Author = 'author';
    case Admin  = 'admin';
}
