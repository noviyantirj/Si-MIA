<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrowing_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained('borrowings')->cascadeOnDelete();
            $table->foreignId('tool_id')->constrained('tools')->restrictOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->timestamps();

            $table->unique(['borrowing_id', 'tool_id']);
        });

        // Pindahkan data peminjaman lama (satu alat per catatan) ke tabel item.
        DB::table('borrowings')
            ->whereNotNull('tool_id')
            ->orderBy('id')
            ->chunk(200, function ($rows) {
                foreach ($rows as $row) {
                    $exists = DB::table('borrowing_items')
                        ->where('borrowing_id', $row->id)
                        ->where('tool_id', $row->tool_id)
                        ->exists();

                    if (! $exists) {
                        DB::table('borrowing_items')->insert([
                            'borrowing_id' => $row->id,
                            'tool_id' => $row->tool_id,
                            'quantity' => 1,
                            'created_at' => $row->created_at ?? now(),
                            'updated_at' => $row->updated_at ?? now(),
                        ]);
                    }
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowing_items');
    }
};
