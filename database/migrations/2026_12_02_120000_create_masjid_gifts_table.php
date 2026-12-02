<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masjid_gifts', function (Blueprint $table) {
            $table->id();
            $table->string('donor_name');
            $table->date('given_on')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('purpose');
            $table->string('receipt_no');
            $table->boolean('receipt_sent')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('masjid_gifts');
    }
};
