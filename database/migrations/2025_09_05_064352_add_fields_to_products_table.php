<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // This migration was renamed after it had already run on some databases,
        // so only the columns that are still missing are added.
        $columns = [
            'title' => fn (Blueprint $table) => $table->string('title')->nullable(),
            'tags' => fn (Blueprint $table) => $table->json('tags')->nullable(),
            'vendor' => fn (Blueprint $table) => $table->string('vendor')->nullable(),
            'featured_image_url' => fn (Blueprint $table) => $table->string('featured_image_url')->nullable(),
            'featured_image_width' => fn (Blueprint $table) => $table->integer('featured_image_width')->nullable(),
            'featured_image_height' => fn (Blueprint $table) => $table->integer('featured_image_height')->nullable(),
            'featured_image_alt_text' => fn (Blueprint $table) => $table->string('featured_image_alt_text')->nullable(),
            'min_price' => fn (Blueprint $table) => $table->decimal('min_price', 15, 2)->nullable(),
            'max_price' => fn (Blueprint $table) => $table->decimal('max_price', 15, 2)->nullable(),
            'currency_code' => fn (Blueprint $table) => $table->string('currency_code', 3)->default('VND'),
            'description' => fn (Blueprint $table) => $table->text('description')->nullable(),
            'images' => fn (Blueprint $table) => $table->json('images')->nullable(),
            'variants' => fn (Blueprint $table) => $table->json('variants')->nullable(),
            'metafields' => fn (Blueprint $table) => $table->json('metafields')->nullable(),
        ];

        $missing = array_diff_key($columns, array_flip(Schema::getColumnListing('products')));

        if ($missing === []) {
            return;
        }

        Schema::table('products', function (Blueprint $table) use ($missing) {
            foreach ($missing as $addColumn) {
                $addColumn($table);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'tags',
                'vendor',
                'featured_image_url',
                'featured_image_width',
                'featured_image_height',
                'featured_image_alt_text',
                'min_price',
                'max_price',
                'currency_code',
                'description',
                'images',
                'variants',
                'metafields',
            ]);
        });
    }
};
