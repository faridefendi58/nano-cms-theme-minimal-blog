<?php

namespace Plugins\Blog\Enums;

enum ArticleStatus: string
{
    case Draft     = 'draft';
    case Published = 'published';
}
