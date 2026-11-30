<?php

use App\CommonClolumns;
use App\Models\ConstantsModel;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    use CommonClolumns;
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //
        Schema::create('constants', function (Blueprint $table) {
            $this->addCommonColumns($table);
            $table->string('code', 150)->unique();
            $table->string('value', 255);
            $table->string('description', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('constants');
    }
};
