
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Membuat tabel suppliers
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('nama_supplier');
            $table->text('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });

        // Melepaskan foreign key kategori lama
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
        });

        // Mengubah nama tabel kategori
        Schema::rename('categories', 'kategoris');

        // Mengubah kolom nama kategori
        Schema::table('kategoris', function (Blueprint $table) {
            $table->renameColumn('name', 'nama_kategori');
	    $table->renameColumn('description', 'deskripsi');

        });

        // Mengubah nama kolom relasi kategori
        Schema::table('barangs', function (Blueprint $table) {
            $table->renameColumn('category_id', 'kategori_id');
        });

        // Menambahkan relasi supplier
        Schema::table('barangs', function (Blueprint $table) {
            $table->foreignId('supplier_id')
                ->nullable()
                ->constrained('suppliers')
                ->nullOnDelete();
        });

        // Membuat foreign key kategori baru
        Schema::table('barangs', function (Blueprint $table) {
            $table->foreign('kategori_id')
                ->references('id')
                ->on('kategoris')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn('supplier_id');
        });

        Schema::table('barangs', function (Blueprint $table) {
            $table->renameColumn('kategori_id', 'category_id');
        });

        Schema::table('kategoris', function (Blueprint $table) {
            $table->renameColumn('nama_kategori', 'name');
	    $table->renameColumn('deskripsi', 'description');
        });

        Schema::rename('kategoris', 'categories');

        Schema::table('barangs', function (Blueprint $table) {
            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->restrictOnDelete();
        });

        Schema::dropIfExists('suppliers');
    }
};
