<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            // relations
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();

            // tracking
            $table->uuid('tracking_token')->unique();

            // status
            $table->enum('status', ['pending','approved','rejected'])->default('pending');

            // who updated
            $table->enum('updated_by', ['admin','postback'])->nullable();

            $table->timestamps();

            // prevent duplicate apply
            $table->unique(['user_id','offer_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('applications');
    }
};
