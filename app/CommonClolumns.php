<?php

namespace App;

use Illuminate\Database\Schema\Blueprint;


trait CommonClolumns
{
    //
    protected function addCommonColumns(Blueprint $table)
    {
        $table->uuid('uuid')->unique();
        $table->dateTime('created_at');
        $table->dateTime('updated_at');
        $table->string('created_by')->nullable();
        $table->string('updated_by')->nullable();
        $table->string('deleted_by')->nullable();
    }
}
