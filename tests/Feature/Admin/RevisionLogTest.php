<?php

namespace Tests\Feature\Admin;

use App\Models\RevisionLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RevisionLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_revision_logs(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::create(['name' => 'admin', 'guard_name' => 'web']));

        $this->actingAs($admin)
            ->post(route('admin.revisions.store'), [
                'category' => 'navigasi',
                'finding' => 'Tautan kembali sulit ditemukan.',
                'status' => 'menunggu',
            ])
            ->assertRedirect(route('admin.revisions.index'));

        $log = RevisionLog::firstOrFail();
        $this->assertSame($admin->id, $log->created_by);
        $this->assertNull($log->revision);

        $this->put(route('admin.revisions.update', $log), [
            'revision' => 'Tombol kembali ditambahkan.',
            'status' => 'selesai',
        ])->assertRedirect(route('admin.revisions.index'));

        $this->assertDatabaseHas('revision_logs', [
            'id' => $log->id,
            'revision' => 'Tombol kembali ditambahkan.',
            'status' => 'selesai',
        ]);

        $this->delete(route('admin.revisions.destroy', $log))
            ->assertRedirect(route('admin.revisions.index'));

        $this->assertDatabaseMissing('revision_logs', ['id' => $log->id]);
    }

    public function test_revision_log_routes_reject_non_admins_and_invalid_categories(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.revisions.index'))
            ->assertForbidden();

        $admin = User::factory()->create();
        $admin->assignRole(Role::create(['name' => 'admin', 'guard_name' => 'web']));

        $this->actingAs($admin)
            ->post(route('admin.revisions.store'), [
                'category' => 'lainnya',
                'finding' => 'Temuan.',
                'status' => 'menunggu',
            ])
            ->assertSessionHasErrors('category');

        $this->assertDatabaseCount('revision_logs', 0);
    }
}
