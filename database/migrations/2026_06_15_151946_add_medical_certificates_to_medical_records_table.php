<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            // Main medical certificate fields
            $table->string('medical_certificate_path')->nullable()->after('notes_health_problems')->comment('Path to uploaded medical certificate file');
            $table->string('medical_certificate_type')->nullable()->after('medical_certificate_path')->comment('Type of certificate: fitness_to_study, medical_clearance, vaccination_certificate, etc.');
            $table->date('certificate_issue_date')->nullable()->after('medical_certificate_type')->comment('Date when certificate was issued');
            $table->date('certificate_expiry_date')->nullable()->after('certificate_issue_date')->comment('Expiry date of certificate if applicable');
            $table->text('certificate_description')->nullable()->after('certificate_expiry_date')->comment('Additional notes about the certificate');
            
            // Additional documents (stored as JSON array)
            $table->json('additional_documents')->nullable()->after('certificate_description')->comment('JSON array of additional medical documents with paths, types, and metadata');
            
            // Add indexes for better performance
            $table->index('medical_certificate_type');
            $table->index('certificate_expiry_date');
        });
    }

    public function down(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            $table->dropColumn([
                'medical_certificate_path',
                'medical_certificate_type',
                'certificate_issue_date',
                'certificate_expiry_date',
                'certificate_description',
                'additional_documents'
            ]);
            
            $table->dropIndex(['medical_certificate_type']);
            $table->dropIndex(['certificate_expiry_date']);
        });
    }
};