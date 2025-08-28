<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Add phone field to users table
 * 
 * This migration adds a nullable phone field to the existing users table.
 * The phone field is positioned after the email field for better organization.
 * 
 * @return void
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds the phone field to the users table.
     * The field is nullable and positioned after the email field.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Removes the phone field from the users table.
     * This allows for rollback if needed.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });
    }
};
