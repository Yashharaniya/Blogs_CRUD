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
        Schema::table('users', function (Blueprint $table) {
            $table->string('mobile', 10)->nullable()->after('email');
            $table->date('dob')->nullable()->after('mobile');
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('dob');
            $table->string('profile_image')->nullable()->after('gender');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('profile_image');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['mobile', 'dob', 'gender', 'profile_image', 'status']);
        });
    }

};
