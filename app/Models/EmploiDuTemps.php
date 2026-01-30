<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmploiDuTemps extends Model
{
    Schema::create('emploi_du_temps', function (Blueprint $table) {
        $table->id();
        $table->string('classe');
        $table->string('matiere');
        $table->string('jour');
        $table->string('heure');
        $table->timestamps();
    });
}
