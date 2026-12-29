<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateForumTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('forum_devices', function (Blueprint $table) {
            $table->id();
            $table->string('display_name', 60);
            $table->string('ip_address', 45)->index();
            $table->string('mac_address', 32)->nullable()->index();
            $table->string('device_token', 64)->unique();
            $table->string('user_agent_hash', 64)->nullable();
            $table->timestamp('last_seen_at')->nullable()->index();
            $table->boolean('is_online')->default(true);
            $table->timestamps();

            $table->index(['is_online', 'last_seen_at'], 'forum_devices_online_seen_idx');
        });

        Schema::create('forum_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forum_device_id')->constrained('forum_devices')->cascadeOnDelete();
            $table->foreignId('reply_to_id')->nullable()->constrained('forum_messages')->nullOnDelete();
            $table->string('channel', 30)->default('umum');
            $table->string('type', 20)->default('text')->index();
            $table->string('sticker_code', 40)->nullable();
            $table->text('body')->nullable();
            $table->timestamps();

            $table->index(['channel', 'id']);
        });

        Schema::create('forum_access_codes', function (Blueprint $table) {
            $table->id();
            $table->string('label', 60);
            $table->string('code_hash', 255);
            $table->string('channel', 30)->nullable()->default(null);
            $table->timestamp('expires_at')->nullable()->default(null);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'expires_at'], 'forum_access_codes_active_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('forum_messages');
        Schema::dropIfExists('forum_devices');
        Schema::dropIfExists('forum_access_codes');
    }
}
