<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('admin_users', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email', 150)->unique();
            $table->string('password', 255);
            $table->enum('role', ['superadmin', 'editor'])->default('editor');
            $table->dateTime('last_login')->nullable();
            $table->timestamps();
        });

        Schema::create('fitur', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->text('deskripsi')->nullable();
            $table->string('icon', 100)->nullable();
            $table->string('warna', 30)->default('#1565C0');
            $table->string('url_instansi', 500)->nullable();
            $table->integer('urutan')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('faq', function (Blueprint $table) {
            $table->id();
            $table->text('pertanyaan');
            $table->text('jawaban');
            $table->string('kategori', 100)->default('Umum');
            $table->integer('urutan')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('ulasan_playstore', function (Blueprint $table) {
            $table->id();
            $table->string('reviewer_alias', 100)->nullable();
            $table->text('ulasan');
            $table->tinyInteger('rating');
            $table->enum('platform', ['android', 'ios', 'huawei'])->default('android');
            $table->date('tanggal_ulasan')->nullable();
            $table->tinyInteger('ditampilkan')->default(1);
            $table->string('sumber_note', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('tentang', function (Blueprint $table) {
            $table->id();
            $table->string('key_name', 100)->unique();
            $table->string('judul', 255)->nullable();
            $table->text('konten')->nullable();
            $table->string('icon', 100)->nullable();
            $table->integer('urutan')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('kontak', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email', 150)->nullable();
            $table->string('subjek', 255)->nullable();
            $table->text('pesan');
            $table->enum('status', ['baru', 'dibaca', 'dibalas'])->default('baru');
            $table->timestamps();
        });

        Schema::create('playstore_info', function (Blueprint $table) {
            $table->id();
            $table->string('metric_key', 100)->unique();
            $table->string('metric_label', 200);
            $table->string('metric_value', 100);
            $table->bigInteger('metric_raw')->default(0);
            $table->string('sumber', 500)->nullable();
            $table->date('per_tanggal')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key_name', 100)->unique();
            $table->text('value')->nullable();
            $table->string('label', 150)->nullable();
            $table->string('group_name', 100)->default('general');
        });

        Schema::create('instansi', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('icon', 100)->default('fas fa-building');
            $table->string('url', 500);
            $table->integer('urutan')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instansi');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('playstore_info');
        Schema::dropIfExists('kontak');
        Schema::dropIfExists('tentang');
        Schema::dropIfExists('ulasan_playstore');
        Schema::dropIfExists('faq');
        Schema::dropIfExists('fitur');
        Schema::dropIfExists('admin_users');
    }
};