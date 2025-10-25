<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        Payment::create([
            'id' => 1, // dapat may laman na research_defenses table
            'reference_no' => 'REF123456',
            'student_name' => 'Juan Dela Cruz',
            'student_email' => 'juan@example.com',
            'level' => 'college',
            'amount' => 500.00,
            'receipt_path' => 'receipts/sample1.png', // dummy image sa storage/app/public/receipts/
            'status' => 'Pending',
        ]);

        Payment::create([
            'id' => 2,
            'reference_no' => 'REF654321',
            'student_name' => 'Maria Santos',
            'student_email' => 'maria@example.com',
            'level' => 'senior_high',
            'amount' => 400.00,
            'receipt_path' => 'receipts/sample2.png',
            'status' => 'Pending',
        ]);
    }
}
