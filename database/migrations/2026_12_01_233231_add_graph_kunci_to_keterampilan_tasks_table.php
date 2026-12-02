<?php

use App\Services\KeterampilanGraphBuilder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('keterampilan_tasks', 'graph_kunci')) {
            Schema::table('keterampilan_tasks', function (Blueprint $table) {
                $table->json('graph_kunci')->nullable()->after('langkah');
            });
        }

        $builder = app(KeterampilanGraphBuilder::class);
        $tasks = DB::table('keterampilan_tasks')->get();

        foreach ($tasks as $task) {
            $langkah = json_decode($task->langkah ?? '[]', true);
            if (! is_array($langkah)) {
                $langkah = [];
            }

            $graph = $builder->fromLangkah($langkah);

            DB::table('keterampilan_tasks')
                ->where('id', $task->id)
                ->update([
                    'graph_kunci' => json_encode($graph),
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('keterampilan_tasks', 'graph_kunci')) {
            Schema::table('keterampilan_tasks', function (Blueprint $table) {
                $table->dropColumn('graph_kunci');
            });
        }
    }
};
