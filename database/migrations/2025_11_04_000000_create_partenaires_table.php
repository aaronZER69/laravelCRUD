<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('partenaires', function (Blueprint $table) {
            $table->id();
            $table->string('nom_institution')->unique();
            $table->string('type'); // école, université, association, entreprise
            $table->date('convention_signee');
            $table->boolean('partenariat_actif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('partenaires');
    }
};
