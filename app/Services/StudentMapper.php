<?php

namespace App\Services;

class StudentMapper
{
    public function map(array $externalData): array
    {
        return [
            'student_code' => (string) $externalData['student_id'],
            'name'         => (string) $externalData['full_name'],
            'email'        => (string) $externalData['email_address'],
            'year'         => (int) $externalData['year_level'],
        ];
    }
}
