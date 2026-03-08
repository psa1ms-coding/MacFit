<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bundles', function (Blueprint $table) {
             $table->id();
        $table->foreignId('category_id')->constrained('categories')->onDelete('cascade'); // category_id
        $table->string('name');
        $table->text('description');
        $table->integer('value');        // price or value
        $table->time('duration');        // duration of bundle
        $table->timestamp('start_time'); // start time if needed
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bundles');
    }
};
