<?php

namespace App\Models;

class Job
{
    public static function all(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Software Engineer',
                'salary' => '$1000',
            ],
            [
                'id' => 2,
                'title' => 'Web Developer',
                'salary' => '$800',
            ],
        ];
    }
}