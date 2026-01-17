<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // تصحيح applicant_id من user.id إلى applicant.id
        DB::statement("
            UPDATE applications 
            SET applicant_id = (
                SELECT a.id 
                FROM applicants a 
                WHERE a.user_id = applications.applicant_id
                LIMIT 1
            )
            WHERE applicant_id IN (
                SELECT u.id 
                FROM users u 
                WHERE u.role = 'applicant'
            )
            AND EXISTS (
                SELECT 1 
                FROM applicants a 
                WHERE a.user_id = applications.applicant_id
            )
        ");
        
        // أو طريقة أبسط إذا فشلت الأولى
        DB::table('applications')->get()->each(function ($app) {
            $applicant = DB::table('applicants')
                          ->where('user_id', $app->applicant_id)
                          ->first();
            
            if ($applicant) {
                DB::table('applications')
                  ->where('id', $app->id)
                  ->update(['applicant_id' => $applicant->id]);
            }
        });
    }

    public function down(): void
    {
        // لا يمكن التراجع بسهولة
    }
};