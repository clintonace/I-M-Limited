<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('content_translations', function (Blueprint $table) {
            $table->id();
            $table->char('hash', 40);       // sha1 of the English text
            $table->string('locale', 5);    // de, fr, es
            $table->text('source');         // English text, for reference
            $table->text('translation');
            $table->timestamps();

            $table->unique(['hash', 'locale']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('content_translations');
    }
};
