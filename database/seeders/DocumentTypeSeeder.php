<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'General',
                'code' => 'general',
                'description' => 'General document type',
                'is_active' => true,
                'sequence' => 1,
            ],
            [
                'name' => 'Invoice',
                'code' => 'invoice',
                'description' => 'Invoice documents',
                'is_active' => true,
                'sequence' => 2,
            ],
            [
                'name' => 'Contract',
                'code' => 'contract',
                'description' => 'Contract documents',
                'is_active' => true,
                'sequence' => 3,
            ],
            [
                'name' => 'Report',
                'code' => 'report',
                'description' => 'Report documents',
                'is_active' => true,
                'sequence' => 4,
            ],
            [
                'name' => 'Policy',
                'code' => 'policy',
                'description' => 'Policy documents',
                'is_active' => true,
                'sequence' => 5,
            ],
            [
                'name' => 'Procedure',
                'code' => 'procedure',
                'description' => 'Procedure documents',
                'is_active' => true,
                'sequence' => 6,
            ],
            [
                'name' => 'Other',
                'code' => 'other',
                'description' => 'Other documents',
                'is_active' => true,
                'sequence' => 7,
            ],
        ];

        foreach ($types as $type) {
            DocumentType::updateOrCreate(
                ['code' => $type['code']],
                $type
            );
        }
    }
}
