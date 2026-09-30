<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            if (! Schema::hasColumn('listings', 'image')) {
                $table->string('image')->nullable();
            }
            if (! Schema::hasColumn('listings', 'name')) {
                $table->string('name')->nullable();
            }
            if (! Schema::hasColumn('listings', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('listings', 'location')) {
                $table->string('location')->nullable();
            }
            if (! Schema::hasColumn('listings', 'start_date')) {
                $table->date('start_date')->nullable();
            }
            if (! Schema::hasColumn('listings', 'end_date')) {
                $table->date('end_date')->nullable();
            }
            if (! Schema::hasColumn('listings', 'reserve_price')) {
                $table->string('reserve_price')->nullable();
            }
            if (! Schema::hasColumn('listings', 'viewing_days')) {
                $table->string('viewing_days')->nullable();
            }
            if (! Schema::hasColumn('listings', 'status')) {
                $table->string('status')->nullable();
            }
            if (! Schema::hasColumn('listings', 'property_document')) {
                $table->string('property_document')->nullable();
            }
        });
    }

    public function down(): void
    {
    }
};