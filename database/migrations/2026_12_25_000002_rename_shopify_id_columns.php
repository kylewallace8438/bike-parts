<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Databases created before Shopify was removed still use the old column
     * names. Existing values are kept, so product links stay valid. Databases
     * that already have the new columns are not changed.
     */
    public function up(): void
    {
        if (Schema::hasColumn('products', 'shopify_id') && ! Schema::hasColumn('products', 'id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->renameColumn('shopify_id', 'id');
            });
        }

        // The old key was a signed column without auto increment.
        $id = collect(Schema::getColumns('products'))->firstWhere('name', 'id');

        if (! $id['auto_increment']) {
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedBigInteger('id', true)->change();
            });
        }

        // Redundant with the primary key.
        if (Schema::hasIndex('products', 'products_shopify_id_unique')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropUnique('products_shopify_id_unique');
            });
        }

        if (Schema::hasColumn('product_category_product', 'product_shopify_id')
            && ! Schema::hasColumn('product_category_product', 'product_id')) {
            Schema::table('product_category_product', function (Blueprint $table) {
                $table->renameColumn('product_shopify_id', 'product_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally empty: the code only works with the new column names.
    }
};
