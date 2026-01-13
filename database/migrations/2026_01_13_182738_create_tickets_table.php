<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Foreign key tanımlar ve silme durumunda ilişkili kayıtları siler
            $table->string('subject'); // Ticket konusu
            $table->text('message'); // Ticket mesajı
            $table->enum('status', ['open', 'in_progress', 'closed'])->default('open'); // Ticket durumu
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium'); // Ticket önceliği
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tickets');
    }
};
