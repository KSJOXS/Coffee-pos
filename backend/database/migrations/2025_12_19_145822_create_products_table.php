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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 12, 2);
            $table->integer('stock')->default(0);
            $table->string('image_url')->nullable();

            // ປັບປຸງການປະກາດ Category ID ໃຫ້ເປັນແບບ Foreign Key ທີ່ສົມບູນ
            $table->foreignId('category_id')
                ->nullable() // ອະນຸຍາດໃຫ້ເປັນຄ່າວ່າງໄດ້ ເພື່ອບໍ່ໃຫ້ Error 500 ເວລາເພີ່ມສິນຄ້າໃໝ່
                ->constrained('categories') // ເຊື່ອມຕໍ່ກັບ Table categories
                ->onDelete('set null'); // ຖ້າລຶບໝວດໝູ່, ໃຫ້ສິນຄ້າໃນໝວດນັ້ນກາຍເປັນຄ່າວ່າງ (ບໍ່ໃຫ້ລຶບສິນຄ້າຖິ້ມ)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
