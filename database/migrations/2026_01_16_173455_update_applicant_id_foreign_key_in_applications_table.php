<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            // 1. إزالة المفتاح الخارجي القديم
            $table->dropForeign(['applicant_id']);
            
            // 2. تغيير العلاقة من users إلى applicants
            $table->foreign('applicant_id')
                  ->references('id')
                  ->on('applicants')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['applicant_id']);
            
            // إعادة العلاقة القديمة
            $table->foreign('applicant_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }
};