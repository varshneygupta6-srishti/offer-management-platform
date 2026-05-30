<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();

            // relation
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();

            $table->string('title');
            $table->text('description');

            $table->decimal('reward', 10, 2);

            $table->dateTime('start_date');
            $table->dateTime('end_date');

            $table->integer('max_applications')->nullable();

            // lifecycle
            $table->enum('status', ['draft','live','paused','closed'])->default('draft');

            $table->timestamps();

            // performance index
            $table->index(['status','start_date','end_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('offers');
    }
};
