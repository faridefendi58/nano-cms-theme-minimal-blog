<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use League\CommonMark\CommonMarkConverter;

class Page extends Model
{
    protected $fillable = [
        'theme_slug',
        'slug',
        'title',
        'content',
        'meta_title',
        'meta_description',
        'is_published',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    /**
     * Render Markdown content as safe HTML.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string, never>
     */
    protected function htmlContent(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->content === null || $this->content === '') {
                return '';
            }

            $converter = new CommonMarkConverter([
                'html_input'         => 'allow',
                'allow_unsafe_links' => false,
            ]);

            return (string) $converter->convert($this->content);
        });
    }
}
