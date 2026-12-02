<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('keterampilan_tasks', function (Blueprint $table) {
            $table->text('feedback_benar')->nullable()->after('langkah');
            $table->text('feedback_salah')->nullable()->after('feedback_benar');
        });

        $jsonPath = database_path('data/bank_ks.json');
        if (File::exists($jsonPath)) {
            $data = json_decode(File::get($jsonPath), true);
            foreach ($data['levels'] ?? [] as $levelData) {
                foreach ($levelData['tugas'] ?? [] as $tugas) {
                    if (! empty($tugas['kode'])) {
                        DB::table('keterampilan_tasks')
                            ->where('kode', $tugas['kode'])
                            ->whereNull('feedback_benar')
                            ->whereNull('feedback_salah')
                            ->update([
                                'feedback_benar' => $tugas['feedback_benar'] ?? null,
                                'feedback_salah' => $tugas['feedback_salah'] ?? null,
                            ]);
                    }
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('keterampilan_tasks', function (Blueprint $table) {
            $table->dropColumn(['feedback_benar', 'feedback_salah']);
        });
    }
};
