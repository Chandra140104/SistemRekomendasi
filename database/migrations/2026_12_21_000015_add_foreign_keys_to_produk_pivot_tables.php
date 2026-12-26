<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const PIVOT_RELATIONS = [
        [
            'table' => 'produk_sub_kategori',
            'master_column' => 'id_sub_kategori',
            'master_table' => 'sub_kategori',
            'fk_produk' => 'fk_produk_sub_kategori_produk',
            'fk_master' => 'fk_produk_sub_kategori_sub_kategori',
        ],
        [
            'table' => 'produk_lokasi_penggunaan',
            'master_column' => 'id_lokasi_penggunaan',
            'master_table' => 'lokasi_penggunaan',
            'fk_produk' => 'fk_produk_lokasi_penggunaan_produk',
            'fk_master' => 'fk_produk_lokasi_penggunaan_lokasi',
        ],
        [
            'table' => 'produk_kebutuhan',
            'master_column' => 'id_kebutuhan',
            'master_table' => 'kebutuhan',
            'fk_produk' => 'fk_produk_kebutuhan_produk',
            'fk_master' => 'fk_produk_kebutuhan_kebutuhan',
        ],
    ];

    public function up(): void
    {
        foreach (self::PIVOT_RELATIONS as $relation) {
            Schema::table($relation['table'], function (Blueprint $table) use ($relation) {
                // Samakan tipe id_produk dengan produk.id_produk (int) agar FK valid di MySQL.
                $table->integer('id_produk')->change();

                $table->foreign('id_produk', $relation['fk_produk'])
                    ->references('id_produk')
                    ->on('produk')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();

                $table->foreign($relation['master_column'], $relation['fk_master'])
                    ->references($relation['master_column'])
                    ->on($relation['master_table'])
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
            });
        }
    }

    public function down(): void
    {
        foreach (self::PIVOT_RELATIONS as $relation) {
            Schema::table($relation['table'], function (Blueprint $table) use ($relation) {
                $table->dropForeign($relation['fk_produk']);
                $table->dropForeign($relation['fk_master']);
                $table->dropIndex($relation['fk_master']);
                $table->unsignedBigInteger('id_produk')->change();
            });
        }
    }
};
