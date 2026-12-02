<?php

namespace Tests\Feature;

use App\Models\KeterampilanTask;
use App\Models\Question;
use App\Models\Simulation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementContentTest extends TestCase
{
    use RefreshDatabase;

    protected function createAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin@flowchatlab.test',
            'role' => 'admin',
        ]);
    }

    protected function createSiswa(): User
    {
        return User::factory()->create([
            'name' => 'Siswa Test',
            'email' => 'siswa@flowchatlab.test',
            'role' => 'siswa',
        ]);
    }

    public function test_guest_cannot_access_new_admin_routes(): void
    {
        $this->get(route('admin.quiz-pengetahuan.index'))->assertRedirect(route('login'));
        $this->get(route('admin.quiz-keterampilan.index'))->assertRedirect(route('login'));
    }

    public function test_regular_siswa_cannot_access_new_admin_routes(): void
    {
        $siswa = $this->createSiswa();

        $this->actingAs($siswa)->get(route('admin.quiz-pengetahuan.index'))->assertStatus(403);
        $this->actingAs($siswa)->get(route('admin.quiz-keterampilan.index'))->assertStatus(403);
    }

    public function test_admin_can_view_and_crud_quiz_pengetahuan(): void
    {
        $admin = $this->createAdmin();

        // 1. Index
        $response = $this->actingAs($admin)->get(route('admin.quiz-pengetahuan.index'));
        $response->assertStatus(200);
        $response->assertSee('Manajemen Quiz Pengetahuan');

        // 2. Create form
        $response = $this->actingAs($admin)->get(route('admin.quiz-pengetahuan.create'));
        $response->assertStatus(200);
        $response->assertSee('Tambah Soal Quiz');

        // 3. Store
        $storeResponse = $this->actingAs($admin)->post(route('admin.quiz-pengetahuan.store'), [
            'question_number' => 101,
            'level' => 'Mudah',
            'symbol_type' => 'terminator',
            'question_text' => 'Simbol apakah yang menandai awal flowchart?',
            'option_a' => 'Oval / Terminator',
            'option_b' => 'Persegi Panjang',
            'option_c' => 'Belah Ketupat',
            'option_d' => 'Jajar Genjang',
            'correct_key' => 'A',
            'explanation' => 'Terminator digunakan untuk Mulai dan Selesai.',
            'points' => 10,
        ]);

        $storeResponse->assertRedirect(route('admin.quiz-pengetahuan.index'));
        $this->assertDatabaseHas('questions', [
            'question_number' => 101,
            'correct_key' => 'A',
            'level' => 'Mudah',
        ]);

        $question = Question::where('question_number', 101)->firstOrFail();

        // 4. Show
        $this->actingAs($admin)->get(route('admin.quiz-pengetahuan.show', $question->id))
            ->assertStatus(200)
            ->assertSee('Simbol apakah yang menandai awal flowchart?');

        // 5. Edit form
        $this->actingAs($admin)->get(route('admin.quiz-pengetahuan.edit', $question->id))
            ->assertStatus(200)
            ->assertSee('Edit Soal Quiz');

        // 6. Update
        $updateResponse = $this->actingAs($admin)->put(route('admin.quiz-pengetahuan.update', $question->id), [
            'question_number' => 101,
            'level' => 'Sedang',
            'symbol_type' => 'terminator',
            'question_text' => 'Pertanyaan yang telah diperbarui admin?',
            'option_a' => 'Pilihan A baru',
            'option_b' => 'Pilihan B baru',
            'option_c' => 'Pilihan C baru',
            'option_d' => 'Pilihan D baru',
            'correct_key' => 'B',
            'explanation' => 'Penjelasan baru terupdate.',
            'points' => 15,
        ]);

        $updateResponse->assertRedirect(route('admin.quiz-pengetahuan.index'));
        $this->assertDatabaseHas('questions', [
            'id' => $question->id,
            'question_text' => 'Pertanyaan yang telah diperbarui admin?',
            'level' => 'Sedang',
            'correct_key' => 'B',
        ]);

        // 7. Destroy
        $deleteResponse = $this->actingAs($admin)->delete(route('admin.quiz-pengetahuan.destroy', $question->id));
        $deleteResponse->assertRedirect(route('admin.quiz-pengetahuan.index'));
        $this->assertDatabaseMissing('questions', ['id' => $question->id]);
    }

    public function test_admin_can_view_and_crud_quiz_keterampilan(): void
    {
        $admin = $this->createAdmin();

        // 1. Index
        $response = $this->actingAs($admin)->get(route('admin.quiz-keterampilan.index'));
        $response->assertStatus(200);
        $response->assertSee('Manajemen Quiz Keterampilan');

        // 2. Create form
        $response = $this->actingAs($admin)->get(route('admin.quiz-keterampilan.create'));
        $response->assertStatus(200);
        $response->assertSee('Tambah Tugas Keterampilan');

        // 3. Store
        $storeResponse = $this->actingAs($admin)->post(route('admin.quiz-keterampilan.store'), [
            'kode' => 'KS-TEST-01',
            'level' => 1,
            'judul' => 'Tugas Uji Coba Keterampilan',
            'soal' => 'Susunlah alur untuk mencetak nama pengguna.',
            'steps' => [
                ['teks' => 'Mulai', 'simbol' => 'T'],
                ['teks' => 'Input Nama', 'simbol' => 'IO'],
                ['teks' => 'Cetak Nama', 'simbol' => 'IO'],
                ['teks' => 'Selesai', 'simbol' => 'T'],
            ],
            'feedback_benar' => 'Feedback kustom saat benar.',
            'feedback_salah' => 'Feedback kustom saat salah.',
        ]);

        $storeResponse->assertRedirect(route('admin.quiz-keterampilan.index'));
        $this->assertDatabaseHas('keterampilan_tasks', [
            'kode' => 'KS-TEST-01',
            'judul' => 'Tugas Uji Coba Keterampilan',
            'level' => 1,
            'feedback_benar' => 'Feedback kustom saat benar.',
            'feedback_salah' => 'Feedback kustom saat salah.',
        ]);

        $task = KeterampilanTask::where('kode', 'KS-TEST-01')->firstOrFail();

        // 4. Show
        $this->actingAs($admin)->get(route('admin.quiz-keterampilan.show', $task->id))
            ->assertStatus(200)
            ->assertSee('Tugas Uji Coba Keterampilan')
            ->assertSee('Feedback kustom saat benar.')
            ->assertSee('Feedback kustom saat salah.');

        // 5. Edit form
        $this->actingAs($admin)->get(route('admin.quiz-keterampilan.edit', $task->id))
            ->assertStatus(200)
            ->assertSee('Edit Tugas Keterampilan')
            ->assertSee('Feedback Jika Jawaban Benar')
            ->assertSee('Feedback Jika Jawaban Salah / Perlu Koreksi');

        // 6. Update
        $updateResponse = $this->actingAs($admin)->put(route('admin.quiz-keterampilan.update', $task->id), [
            'kode' => 'KS-TEST-01',
            'level' => 2,
            'judul' => 'Tugas Keterampilan Diperbarui',
            'soal' => 'Skenario terupdate oleh admin.',
            'steps' => [
                ['teks' => 'Mulai Baru', 'simbol' => 'T'],
                ['teks' => 'Proses Data', 'simbol' => 'P'],
                ['teks' => 'Selesai Baru', 'simbol' => 'T'],
            ],
            'feedback_benar' => 'Feedback benar diperbarui admin.',
            'feedback_salah' => 'Feedback salah diperbarui admin.',
        ]);

        $updateResponse->assertRedirect(route('admin.quiz-keterampilan.index'));
        $this->assertDatabaseHas('keterampilan_tasks', [
            'id' => $task->id,
            'judul' => 'Tugas Keterampilan Diperbarui',
            'level' => 2,
            'feedback_benar' => 'Feedback benar diperbarui admin.',
            'feedback_salah' => 'Feedback salah diperbarui admin.',
        ]);

        // 7. Destroy
        $deleteResponse = $this->actingAs($admin)->delete(route('admin.quiz-keterampilan.destroy', $task->id));
        $deleteResponse->assertRedirect(route('admin.quiz-keterampilan.index'));
        $this->assertDatabaseMissing('keterampilan_tasks', ['id' => $task->id]);
    }

    public function test_admin_can_crud_quiz_keterampilan_via_graph_json_and_validates_decision_branches(): void
    {
        $admin = $this->createAdmin();

        $invalidGraph = [
            'nodes' => [
                ['id' => 'n1', 'simbol' => 'T', 'teks' => 'Mulai', 'x' => 300, 'y' => 40],
                ['id' => 'n2', 'simbol' => 'D', 'teks' => 'Apakah lulus?', 'x' => 300, 'y' => 160],
                ['id' => 'n3', 'simbol' => 'T', 'teks' => 'Selesai', 'x' => 300, 'y' => 300],
            ],
            'edges' => [
                ['id' => 'e1', 'from' => 'n1', 'fromPort' => 'out', 'to' => 'n2', 'toPort' => 'in'],
                ['id' => 'e2', 'from' => 'n2', 'fromPort' => 'ya', 'to' => 'n3', 'toPort' => 'in'],
            ],
        ];

        $invalidResponse = $this->actingAs($admin)->post(route('admin.quiz-keterampilan.store'), [
            'kode' => 'KS-GRAPH-INV',
            'level' => 2,
            'judul' => 'Uji Validasi Keputusan',
            'soal' => 'Harus gagal karena cabang Tidak kosong.',
            'graph_json' => json_encode($invalidGraph, JSON_THROW_ON_ERROR),
        ]);
        $invalidResponse->assertSessionHasErrors('graph_json');
        $this->assertDatabaseMissing('keterampilan_tasks', ['kode' => 'KS-GRAPH-INV']);

        $validGraph = [
            'nodes' => [
                ['id' => 'n1', 'simbol' => 'T', 'teks' => 'Mulai', 'x' => 300, 'y' => 40],
                ['id' => 'n2', 'simbol' => 'D', 'teks' => 'Apakah nilai >= 75?', 'x' => 300, 'y' => 150],
                ['id' => 'n3', 'simbol' => 'IO', 'teks' => 'Cetak Lulus', 'x' => 120, 'y' => 280],
                ['id' => 'n4', 'simbol' => 'P', 'teks' => 'Ikuti Remedial', 'x' => 480, 'y' => 280],
                ['id' => 'n5', 'simbol' => 'T', 'teks' => 'Selesai', 'x' => 300, 'y' => 400],
            ],
            'edges' => [
                ['id' => 'e1', 'from' => 'n1', 'fromPort' => 'out', 'to' => 'n2', 'toPort' => 'in'],
                ['id' => 'e2', 'from' => 'n2', 'fromPort' => 'ya', 'to' => 'n3', 'toPort' => 'in'],
                ['id' => 'e3', 'from' => 'n2', 'fromPort' => 'tidak', 'to' => 'n4', 'toPort' => 'in'],
                ['id' => 'e4', 'from' => 'n3', 'fromPort' => 'out', 'to' => 'n5', 'toPort' => 'in'],
                ['id' => 'e5', 'from' => 'n4', 'fromPort' => 'out', 'to' => 'n5', 'toPort' => 'in'],
            ],
        ];

        $storeResponse = $this->actingAs($admin)->post(route('admin.quiz-keterampilan.store'), [
            'kode' => 'KS-GRAPH-01',
            'level' => 2,
            'judul' => 'Percabangan Nilai Kelulusan',
            'soal' => 'Bangun flowchart penentuan kelulusan dengan cabang Ya dan Tidak.',
            'graph_json' => json_encode($validGraph, JSON_THROW_ON_ERROR),
            'feedback_benar' => 'Struktur graph percabangan tepat.',
            'feedback_salah' => 'Periksa kembali cabang Ya dan Tidak.',
        ]);

        $storeResponse->assertRedirect(route('admin.quiz-keterampilan.index'));

        $task = KeterampilanTask::where('kode', 'KS-GRAPH-01')->firstOrFail();
        $this->assertIsArray($task->graph_kunci);
        $this->assertCount(5, $task->graph_kunci['nodes']);
        $this->assertCount(5, $task->graph_kunci['edges']);
        $this->assertIsArray($task->langkah);
        $this->assertNotEmpty($task->langkah);

        $this->actingAs($admin)->get(route('admin.quiz-keterampilan.show', $task->id))
            ->assertStatus(200)
            ->assertSee('id="admin-show-flowchart-paper"', false)
            ->assertSee('Percabangan Nilai Kelulusan');

        $updatedGraph = $validGraph;
        $updatedGraph['nodes'][2]['teks'] = 'Tampilkan Selamat Lulus';

        $updateResponse = $this->actingAs($admin)->put(route('admin.quiz-keterampilan.update', $task->id), [
            'kode' => 'KS-GRAPH-01',
            'level' => 2,
            'judul' => 'Percabangan Nilai Kelulusan Revisi',
            'soal' => 'Skenario revisi percabangan kelulusan.',
            'graph_json' => json_encode($updatedGraph, JSON_THROW_ON_ERROR),
            'feedback_benar' => 'Tepat sekali.',
            'feedback_salah' => 'Masih keliru.',
        ]);

        $updateResponse->assertRedirect(route('admin.quiz-keterampilan.index'));
        $task->refresh();
        $this->assertSame('Percabangan Nilai Kelulusan Revisi', $task->judul);
        $this->assertSame('Tampilkan Selamat Lulus', $task->graph_kunci['nodes'][2]['teks']);
    }

    public function test_simulasi_page_loads_dynamic_simulations_from_db(): void
    {
        Simulation::create([
            'level_number' => 1,
            'order' => 1,
            'is_active' => true,
            'layout_type' => 'branching',
            'title' => 'Simulasi Dinamis DB Test',
            'desc' => 'Deskripsi simulasi dinamis dari database.',
            'expected_symbol' => 'decision',
            'slot_prompt' => 'Pasang Simbol Keputusan',
            'slot_condition_text' => '< Nilai >= 75 ? >',
            'slot_text_inside' => 'Nilai >= 75 ?',
            'hint_text' => 'Petunjuk decision.',
            'success_title' => 'Berhasil!',
            'success_desc' => 'Tuntas.',
        ]);

        $response = $this->get(route('simulasi'));
        $response->assertStatus(200);
        $response->assertSee('Simulasi Dinamis DB Test');
    }

    public function test_admin_sidebar_is_sticky_and_has_all_management_links(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);

        // Sidebar sticky screen-height class
        $response->assertSee('sticky top-0 h-screen');

        // Navigation links
        $response->assertSee(route('admin.quiz-pengetahuan.index'));
        $response->assertSee(route('admin.quiz-keterampilan.index'));

        // Dashboard management quick cards (Simulasi admin dihapus)
        $response->assertSee('Manajemen Bank Soal');
        $response->assertDontSee('Simulasi Flowchart');
        $response->assertDontSee('/admin/simulasi');

        $this->actingAs($admin)->get('/admin/simulasi')->assertStatus(404);
    }

    public function test_website_shows_admin_panel_dropdown_for_admin_user(): void
    {
        $admin = $this->createAdmin();
        $siswa = $this->createSiswa();

        // Admin visiting website home sees panel link in profile hover dropdown
        $adminResponse = $this->actingAs($admin)->get(route('home'));
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('Panel Administrator');
        $adminResponse->assertSee(route('admin.dashboard'));

        // Student visiting home does NOT see panel link
        $siswaResponse = $this->actingAs($siswa)->get(route('home'));
        $siswaResponse->assertStatus(200);
        $siswaResponse->assertDontSee('Panel Administrator');
        $siswaResponse->assertDontSee(route('admin.dashboard'));
    }

    public function test_admin_edit_forms_are_full_width(): void
    {
        $admin = $this->createAdmin();

        $question = Question::first();
        if ($question) {
            $resp = $this->actingAs($admin)->get(route('admin.quiz-pengetahuan.edit', $question->id));
            $resp->assertStatus(200);
            $resp->assertDontSee('max-w-4xl');
            $resp->assertSee('w-full');
        }

        $task = KeterampilanTask::first();
        if ($task) {
            $resp = $this->actingAs($admin)->get(route('admin.quiz-keterampilan.edit', $task->id));
            $resp->assertStatus(200);
            $resp->assertDontSee('max-w-4xl');
            $resp->assertSee('w-full');
        }
    }
}
