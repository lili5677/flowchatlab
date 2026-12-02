<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFeatureTest extends TestCase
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
            'name' => 'Budi Siswa',
            'email' => 'budi@smk.sch.id',
            'role' => 'siswa',
            'nis' => '12345',
            'kelas' => 'X RPL 1',
        ]);
    }

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_login_page_renders_single_unified_form_without_guru_tab(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Akun');
        $response->assertSee('EMAIL');
        $response->assertSee('KATA SANDI');
        $response->assertDontSee('tab-login-guru');
        $response->assertDontSee('Guru / Pembimbing');
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = $this->createAdmin();

        $response = $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_student_login_redirects_to_home(): void
    {
        $siswa = $this->createSiswa();

        $response = $this->post(route('login'), [
            'email' => $siswa->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($siswa);
    }

    public function test_regular_siswa_cannot_access_admin_dashboard(): void
    {
        $siswa = $this->createSiswa();

        $response = $this->actingAs($siswa)->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_admin_can_access_dashboard_and_see_statistics(): void
    {
        $admin = $this->createAdmin();
        $this->createSiswa();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Administrator');
        $response->assertSee('Total Siswa');
        $response->assertSee('Quiz Pengetahuan');
        $response->assertSee('Praktik Keterampilan');
    }

    public function test_admin_can_view_user_management_list(): void
    {
        $admin = $this->createAdmin();
        $siswa = $this->createSiswa();

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen Pengguna');
        $response->assertSee($siswa->name);
        $response->assertSee($siswa->email);
        $response->assertSee($siswa->nis);
    }

    public function test_admin_can_create_new_user(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Siswa Baru',
            'email' => 'siswabaru@smk.sch.id',
            'password' => 'secret1234',
            'role' => 'siswa',
            'school' => 'SMK Negeri 2',
            'nis' => '998877',
            'kelas' => 'X RPL 2',
            'points' => 10,
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'siswabaru@smk.sch.id',
            'role' => 'siswa',
            'nis' => '998877',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'user_created',
        ]);
    }

    public function test_admin_can_update_existing_user(): void
    {
        $admin = $this->createAdmin();
        $siswa = $this->createSiswa();

        $response = $this->actingAs($admin)->put(route('admin.users.update', $siswa->id), [
            'name' => 'Budi Diperbarui',
            'email' => $siswa->email,
            'role' => 'siswa',
            'school' => 'SMKN 1 Bandung',
            'nis' => '54321',
            'kelas' => 'XI RPL 1',
            'points' => 50,
            'skor_praktik' => 88,
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $siswa->refresh();
        $this->assertSame('Budi Diperbarui', $siswa->name);
        $this->assertSame('54321', $siswa->nis);
        $this->assertSame(88, $siswa->skor_praktik);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'user_updated',
        ]);
    }

    public function test_admin_cannot_delete_themselves(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin->id));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_can_delete_another_user(): void
    {
        $admin = $this->createAdmin();
        $siswa = $this->createSiswa();

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $siswa->id));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $siswa->id]);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'user_deleted',
        ]);
    }

    public function test_admin_can_view_student_progress_page(): void
    {
        $admin = $this->createAdmin();
        $siswa = $this->createSiswa();
        $siswa->update(['skor_praktik' => 95]);

        $response = $this->actingAs($admin)->get(route('admin.progress.index'));

        $response->assertStatus(200);
        $response->assertSee('Progress Pengerjaan Siswa &amp; Statistik', false);
        $response->assertSee($siswa->name);
        $response->assertSee('95');
    }

    public function test_admin_can_inspect_quiz_attempt_details(): void
    {
        $admin = $this->createAdmin();
        $siswa = $this->createSiswa();

        $question = Question::create([
            'question_number' => 1,
            'level' => 'Mudah',
            'question_text' => 'Simbol terminator berfungsi untuk apa?',
            'symbol_type' => 'terminator',
            'options' => [
                ['id' => 'a', 'text' => 'Awal/Akhir alur'],
                ['id' => 'b', 'text' => 'Proses'],
            ],
            'correct_key' => 'a',
            'explanation' => 'Terminator melambangkan awal atau akhir program.',
            'points' => 5,
        ]);

        $attempt = QuizAttempt::create([
            'user_id' => $siswa->id,
            'status' => 'completed',
            'started_at' => now()->subMinutes(5),
            'completed_at' => now(),
            'score' => 100,
            'points_earned' => 5,
            'correct_count' => 1,
            'total_questions' => 1,
            'is_passed' => true,
            'predicate' => 'Sangat Baik',
        ]);

        $attempt->answers()->create([
            'question_id' => $question->id,
            'selected_option' => 'a',
            'is_correct' => true,
            'points_awarded' => 5,
            'answered_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.progress.quiz-detail', $attempt->id));

        $response->assertStatus(200);
        $response->assertSee('Detail Evaluasi Quiz Pengetahuan');
        $response->assertSee('Simbol terminator berfungsi untuk apa?');
        $response->assertSee('Awal/Akhir alur');
        $response->assertSee('Benar (+5 Pts)');
    }

    public function test_admin_can_view_and_purge_activity_logs(): void
    {
        $admin = $this->createAdmin();

        $oldLog = ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'login',
            'description' => 'User Admin Utama berhasil masuk.',
        ]);
        $oldLog->timestamps = false;
        $oldLog->created_at = now()->subDays(40);
        $oldLog->save();

        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'quiz_started',
            'description' => 'Siswa memulai kuis.',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.activity-logs.index'));
        $response->assertStatus(200);
        $response->assertSee('Log Aktifitas Sistem');
        $response->assertSee('User Admin Utama berhasil masuk.');
        $response->assertSee('Siswa memulai kuis.');

        // Purge logs older than 30 days
        $purgeResponse = $this->actingAs($admin)->post(route('admin.activity-logs.purge'), [
            'days' => 30,
        ]);

        $purgeResponse->assertRedirect(route('admin.activity-logs.index'));
        $this->assertDatabaseMissing('activity_logs', [
            'description' => 'User Admin Utama berhasil masuk.',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'description' => 'Siswa memulai kuis.',
        ]);
    }

    public function test_admin_layout_includes_collapsible_sidebar_controls(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('id="admin-sidebar"', false);
        $response->assertSee('id="admin-sidebar-toggle"', false);
        $response->assertSee('id="admin-sidebar-backdrop"', false);
    }

    public function test_guru_role_is_removed_from_admin_and_registration(): void
    {
        $admin = $this->createAdmin();
        $siswa = $this->createSiswa();

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertDontSee('Total Guru');

        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertStatus(200)
            ->assertDontSee('Guru SMK')
            ->assertDontSee('role=guru');

        $this->actingAs($admin)->get(route('admin.users.create'))
            ->assertStatus(200)
            ->assertDontSee('Guru SMK (Pendidik)')
            ->assertDontSee('value="guru"', false);

        $this->actingAs($admin)->get(route('admin.users.edit', $siswa->id))
            ->assertStatus(200)
            ->assertDontSee('Guru SMK (Pendidik)')
            ->assertDontSee('value="guru"', false);

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Test Guru',
            'email' => 'guru@smk.sch.id',
            'password' => 'secret1234',
            'role' => 'guru',
        ])->assertSessionHasErrors('role');

        $this->actingAs($admin)->put(route('admin.users.update', $siswa->id), [
            'name' => $siswa->name,
            'email' => $siswa->email,
            'role' => 'guru',
        ])->assertSessionHasErrors('role');

        auth()->logout();

        $this->post(route('register'), [
            'name' => 'Daftar Guru',
            'school' => 'SMKN 1',
            'email' => 'daftarguru@smk.sch.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'guru',
            'terms' => '1',
        ])->assertSessionHasErrors('role');
    }

    public function test_admin_can_view_student_keterampilan_history_and_diagram_detail(): void
    {
        $admin = $this->createAdmin();
        $siswa = $this->createSiswa();
        $siswa->update(['skor_praktik' => 92]);

        $loginLog = ActivityLog::create([
            'user_id' => $siswa->id,
            'action' => 'login',
            'description' => 'Siswa masuk.',
        ]);

        $keterampilanLog = ActivityLog::create([
            'user_id' => $siswa->id,
            'action' => 'keterampilan_completed',
            'description' => 'Siswa Budi Siswa menyelesaikan Quiz Keterampilan (Skor Praktik: 92).',
            'properties' => [
                'skor_praktik' => 92,
                'skor_akhir' => 92,
                'task_scores' => [100, 84],
                'tasks' => [
                    [
                        'kode' => 'KS-1-1',
                        'level' => 1,
                        'nama_level' => 'Mudah',
                        'judul' => 'Keliling Persegi',
                        'soal' => 'Hitung keliling persegi.',
                    ],
                    [
                        'kode' => 'KS-2-1',
                        'level' => 2,
                        'nama_level' => 'Sedang',
                        'judul' => 'Cek Kelulusan',
                        'soal' => 'Cek nilai kelulusan siswa.',
                    ],
                ],
                'results' => [
                    [
                        'mode' => 'graph',
                        'skor' => 100,
                        'is_semua_benar' => true,
                        'pesan' => ['Semua simbol dan alur panah flowchart sudah tepat!'],
                        'node_evaluations' => [
                            'n1' => ['node_id' => 'n1', 'is_salah' => false],
                        ],
                        'edge_evaluations' => [],
                        'siswa_graph' => [
                            'nodes' => [
                                ['id' => 'n1', 'simbol' => 'T', 'teks' => 'Mulai', 'x' => 200, 'y' => 40],
                            ],
                            'edges' => [],
                        ],
                    ],
                    [
                        'mode' => 'graph',
                        'skor' => 84,
                        'is_semua_benar' => false,
                        'pesan' => ['Simbol pada “Cek” salah (Proses), seharusnya memakai simbol Keputusan.'],
                        'node_evaluations' => [],
                        'edge_evaluations' => [],
                        'siswa_graph' => [
                            'nodes' => [
                                ['id' => 'n1', 'simbol' => 'P', 'teks' => 'Cek', 'x' => 220, 'y' => 100],
                            ],
                            'edges' => [],
                        ],
                    ],
                ],
            ],
        ]);

        $showResponse = $this->actingAs($admin)->get(route('admin.users.show', $siswa->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Riwayat Quiz Keterampilan (Praktik Flowchart)');
        $showResponse->assertSee('KS-1-1: 100');
        $showResponse->assertSee('Sangat Terampil');
        $showResponse->assertSee(route('admin.progress.keterampilan-detail', $keterampilanLog->id));

        $detailResponse = $this->actingAs($admin)->get(route('admin.progress.keterampilan-detail', $keterampilanLog->id));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Detail Evaluasi Quiz Keterampilan');
        $detailResponse->assertSee('Keliling Persegi');
        $detailResponse->assertSee('id="admin-keterampilan-paper-0"', false);
        $detailResponse->assertSee('id="admin-keterampilan-paper-1"', false);

        $this->actingAs($admin)->get(route('admin.progress.keterampilan-detail', $loginLog->id))
            ->assertStatus(404);
    }

    public function test_admin_can_export_csv_and_print_comprehensive_student_progress_report(): void
    {
        $admin = $this->createAdmin();
        $siswa = $this->createSiswa();
        $siswa->update(['skor_praktik' => 90, 'points' => 65]);

        QuizAttempt::create([
            'user_id' => $siswa->id,
            'status' => 'completed',
            'started_at' => now()->subMinutes(10),
            'completed_at' => now()->subMinutes(2),
            'score' => 85,
            'points_earned' => 45,
            'correct_count' => 17,
            'total_questions' => 20,
            'is_passed' => true,
            'predicate' => 'Baik',
        ]);

        ActivityLog::create([
            'user_id' => $siswa->id,
            'action' => 'keterampilan_completed',
            'description' => 'Selesai praktik',
            'properties' => [
                'skor_akhir' => 90,
                'skor_praktik' => 90,
                'tasks' => [],
                'results' => [],
            ],
        ]);

        $progressPage = $this->actingAs($admin)->get(route('admin.progress.index'));
        $progressPage->assertStatus(200);
        $progressPage->assertSee('Unduh Laporan CSV');
        $progressPage->assertSee(route('admin.progress.export'));
        $progressPage->assertSee('Cetak Laporan / PDF');
        $progressPage->assertSee(route('admin.progress.print'));
        $progressPage->assertSee('Lihat Diagram');

        $csvResponse = $this->actingAs($admin)->get(route('admin.progress.export'));
        $csvResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('Content-Type'));
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('Percobaan Quiz Pengetahuan', $csvContent);
        $this->assertStringContainsString('Percobaan Quiz Keterampilan', $csvContent);
        $this->assertStringContainsString('Skor Keterampilan Tertinggi', $csvContent);
        $this->assertStringContainsString('Budi Siswa', $csvContent);
        $this->assertStringContainsString('LULUS', $csvContent);
        $this->assertStringContainsString('Sangat Terampil', $csvContent);

        $printResponse = $this->actingAs($admin)->get(route('admin.progress.print'));
        $printResponse->assertStatus(200);
        $printResponse->assertSee('Attempt Keterampilan');
        $printResponse->assertSee('Budi Siswa');
        $printResponse->assertSee('Sangat Terampil');
    }
}
