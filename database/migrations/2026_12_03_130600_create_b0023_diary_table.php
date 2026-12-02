<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0023_diary', function (Blueprint $table) {
            $table->id();
            $table->string('entry_title');
            $table->dateTime('happened_at')->nullable();
            $table->string('owner_name');
            $table->string('location_name');
            $table->string('severity');
            $table->string('attachment_ref');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0023_diary');
    }
};
