<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCommittee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminEventCommitteeTest extends TestCase
{
    use RefreshDatabase;

    private function makeEvent(array $overrides = []): Event
    {
        return Event::create(array_merge([
            'title' => 'Event Uji',
            'slug' => 'event-uji-' . uniqid(),
            'description' => 'Deskripsi event',
            'location' => 'Gedung Rektorat',
            'start_date' => '2026-12-28 08:00:00',
            'end_date' => '2026-12-29 17:00:00',
            'status' => 'upcoming',
        ], $overrides));
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Event Uji Diperbarui',
            'description' => 'Deskripsi event diperbarui',
            'location' => 'Gedung Rektorat',
            'start_date' => '2026-12-28',
            'end_date' => '2026-12-29',
            'status' => 'upcoming',
        ], $overrides);
    }

    public function test_halaman_edit_dan_tambah_event_bisa_dirender(): void
    {
        $user = User::factory()->create();
        $event = $this->makeEvent();

        $this->actingAs($user)
            ->get(route('admin.events.edit', $event))
            ->assertOk()
            ->assertSee('Susunan Panitia');

        $this->actingAs($user)
            ->get(route('admin.events.create'))
            ->assertOk()
            ->assertSee('Susunan Panitia');
    }

    public function test_update_menyimpan_panitia_baru_walau_id_berawalan_17(): void
    {
        $user = User::factory()->create();
        $event = $this->makeEvent();

        $response = $this->actingAs($user)->put(route('admin.events.update', $event), $this->validPayload([
            'committees' => [
                [
                    'id' => '1700000000000',
                    'name' => 'Budi Santoso',
                    'role' => 'Ketua Pelaksana',
                    'sort_order' => 0,
                    'existing_photo' => '',
                ],
            ],
        ]));

        $response->assertRedirect(route('admin.events.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('event_committees', [
            'event_id' => $event->id,
            'name' => 'Budi Santoso',
            'role' => 'Ketua Pelaksana',
        ]);
    }

    public function test_panitia_terisi_sebagian_ditolak_dan_event_tidak_ikut_berubah(): void
    {
        $user = User::factory()->create();
        $event = $this->makeEvent();

        $response = $this->actingAs($user)
            ->from(route('admin.events.edit', $event))
            ->put(route('admin.events.update', $event), $this->validPayload([
                'title' => 'Judul Tidak Boleh Tersimpan',
                'committees' => [
                    [
                        'id' => '',
                        'name' => 'Budi Santoso',
                        'role' => '',
                        'sort_order' => 0,
                        'existing_photo' => '',
                    ],
                ],
            ]));

        $response->assertRedirect(route('admin.events.edit', $event));
        $response->assertSessionHasErrors('committees.0.role');

        $this->assertDatabaseCount('event_committees', 0);
        $this->assertDatabaseMissing('events', [
            'id' => $event->id,
            'title' => 'Judul Tidak Boleh Tersimpan',
        ]);
        $this->assertSame('Event Uji', $event->fresh()->title);
    }

    public function test_halaman_edit_dan_tambah_menampilkan_error_inline_panitia_setelah_validasi_gagal(): void
    {
        $user = User::factory()->create();
        $event = $this->makeEvent();

        $session = [
            'errors' => [
                'default' => [
                    'messages' => [
                        'committees.0.role' => ['Jabatan panitia baris ke-1 wajib diisi.'],
                    ],
                    'format' => ':message',
                ],
            ],
            '_old_input' => [
                'committees' => [
                    [
                        'id' => '',
                        'name' => 'Budi Santoso',
                        'role' => '',
                        'sort_order' => 0,
                        'existing_photo' => '',
                    ],
                ],
            ],
        ];

        $this->actingAs($user)
            ->withSession($session)
            ->get(route('admin.events.edit', $event))
            ->assertOk()
            ->assertSee('Jabatan panitia baris ke-1 wajib diisi.')
            ->assertSee('"0":{"role":"Jabatan panitia baris ke-1 wajib diisi."}', false)
            ->assertSee('Budi Santoso');

        $this->actingAs($user)
            ->withSession($session)
            ->get(route('admin.events.create'))
            ->assertOk()
            ->assertSee('Jabatan panitia baris ke-1 wajib diisi.')
            ->assertSee('"0":{"role":"Jabatan panitia baris ke-1 wajib diisi."}', false)
            ->assertSee('Budi Santoso');
    }

    public function test_baris_panitia_kosong_tidak_menyimpan_apa_pun_dan_tidak_menghalangi_update(): void
    {
        $user = User::factory()->create();
        $event = $this->makeEvent();

        $response = $this->actingAs($user)->put(route('admin.events.update', $event), $this->validPayload([
            'committees' => [
                [
                    'id' => '',
                    'name' => '',
                    'role' => '',
                    'sort_order' => 0,
                    'existing_photo' => '',
                ],
            ],
        ]));

        $response->assertRedirect(route('admin.events.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseCount('event_committees', 0);
        $this->assertSame('Event Uji Diperbarui', $event->fresh()->title);
    }

    public function test_update_panitia_lama_dengan_id_asli_berawalan_17_tetap_memperbarui_baris_yang_sama(): void
    {
        $user = User::factory()->create();
        $event = $this->makeEvent();

        DB::table('event_committees')->insert([
            'id' => 17001,
            'event_id' => $event->id,
            'name' => 'Nama Lama',
            'role' => 'Jabatan Lama',
            'photo' => null,
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($user)->put(route('admin.events.update', $event), $this->validPayload([
            'committees' => [
                [
                    'id' => '17001',
                    'name' => 'Nama Baru',
                    'role' => 'Jabatan Baru',
                    'sort_order' => 0,
                    'existing_photo' => '',
                ],
            ],
        ]));

        $response->assertRedirect(route('admin.events.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseCount('event_committees', 1);
        $this->assertDatabaseHas('event_committees', [
            'id' => 17001,
            'event_id' => $event->id,
            'name' => 'Nama Baru',
            'role' => 'Jabatan Baru',
        ]);
    }

    public function test_id_panitia_milik_event_lain_tidak_bisa_diubah(): void
    {
        $user = User::factory()->create();
        $event = $this->makeEvent();
        $eventLain = $this->makeEvent(['title' => 'Event Lain', 'slug' => 'event-lain']);

        $panitiaLain = EventCommittee::create([
            'event_id' => $eventLain->id,
            'name' => 'Panitia Event Lain',
            'role' => 'Jabatan Asli',
            'sort_order' => 0,
        ]);

        $response = $this->actingAs($user)->put(route('admin.events.update', $event), $this->validPayload([
            'committees' => [
                [
                    'id' => (string) $panitiaLain->id,
                    'name' => 'Nama Disusupi',
                    'role' => 'Jabatan Disusupi',
                    'sort_order' => 0,
                    'existing_photo' => '',
                ],
            ],
        ]));

        $response->assertRedirect(route('admin.events.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('event_committees', [
            'id' => $panitiaLain->id,
            'event_id' => $eventLain->id,
            'name' => 'Panitia Event Lain',
            'role' => 'Jabatan Asli',
        ]);
        $this->assertDatabaseHas('event_committees', [
            'event_id' => $event->id,
            'name' => 'Nama Disusupi',
            'role' => 'Jabatan Disusupi',
        ]);
    }

    public function test_foto_panitia_manual_ikut_tersimpan(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $event = $this->makeEvent();

        $response = $this->actingAs($user)->put(route('admin.events.update', $event), $this->validPayload([
            'committees' => [
                [
                    'id' => '',
                    'name' => 'Siti Aminah',
                    'role' => 'Sekretaris',
                    'sort_order' => 0,
                    'existing_photo' => '',
                    'photo' => UploadedFile::fake()->image('ketua.jpg', 120, 120),
                ],
            ],
        ]));

        $response->assertRedirect(route('admin.events.index'));
        $response->assertSessionHasNoErrors();

        $committee = EventCommittee::where('event_id', $event->id)->firstOrFail();
        $this->assertNotNull($committee->photo);
        Storage::disk('public')->assertExists($committee->photo);
    }
}
