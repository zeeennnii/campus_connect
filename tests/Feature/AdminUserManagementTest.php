<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('student');
            $table->string('profile_photo_path')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->constrained('users')->restrictOnDelete();
        });
        Schema::create('event_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        });
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->role = 'admin';
        $user->save();

        return $user;
    }

    public function test_tabs_show_only_selected_role_and_preserve_role_on_pagination(): void
    {
        $admin = $this->admin();
        $student = User::factory()->create(['name' => 'Student Example']);

        $this->actingAs($admin)->get('/admin/users?role=admin')
            ->assertOk()->assertSee($admin->email)->assertDontSee($student->email)->assertSee('Add Admin');

        $this->get('/admin/users?role=student')
            ->assertOk()->assertSee($student->email)->assertDontSee($admin->email)->assertSee('Add Student');

        $this->get('/admin/users?role=other')->assertNotFound();
    }

    public function test_admin_can_create_both_roles_and_role_is_taken_from_url(): void
    {
        $this->actingAs($this->admin());

        foreach (['admin', 'student'] as $role) {
            $email = $role.'@example.test';
            $this->post('/admin/users/create/'.$role, [
                'name' => ucfirst($role),
                'email' => $email,
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => $role === 'admin' ? 'student' : 'admin',
            ])->assertSessionHasNoErrors()->assertRedirect('/admin/users?role='.$role);

            $user = User::where('email', $email)->firstOrFail();
            $this->assertSame($role, $user->role);
            $this->assertTrue(Hash::check('password123', $user->password));
        }

        $this->post('/admin/users/create/owner')->assertNotFound();
    }

    public function test_create_validates_password_confirmation_and_unique_email(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/admin/users/create/student', [
            'name' => 'Student',
            'email' => $admin->email,
            'password' => 'password123',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_view_and_edit_user_do_not_allow_role_changes(): void
    {
        $admin = $this->admin();
        $student = User::factory()->create();
        $this->actingAs($admin)->get('/admin/users/'.$student->id)->assertOk()->assertSee($student->email);
        $this->get('/admin/users/'.$student->id.'/edit')->assertOk()->assertSee($student->name);

        $this->patch('/admin/users/'.$student->id, [
            'name' => 'New Name',
            'email' => $student->email,
            'role' => 'admin',
        ])->assertSessionHasNoErrors()->assertRedirect('/admin/users?role=student');

        $this->assertSame('student', $student->refresh()->role);
        $this->assertSame('New Name', $student->name);
        $this->patch('/admin/users/'.$student->id.'/role', ['role' => 'admin'])->assertNotFound();
    }

    public function test_admin_can_delete_user_but_not_self_or_event_organizer(): void
    {
        $admin = $this->admin();
        $student = User::factory()->create();
        $organizer = User::factory()->create();
        DB::table('events')->insert(['organizer_id' => $organizer->id]);

        $this->actingAs($admin)->delete('/admin/users/'.$admin->id)->assertSessionHasErrors('delete');
        $this->delete('/admin/users/'.$organizer->id)->assertSessionHasErrors('delete');
        $this->assertDatabaseHas('users', ['id' => $organizer->id]);
        $this->delete('/admin/users/'.$student->id)->assertSessionHasNoErrors()->assertRedirect('/admin/users?role=student');
        $this->assertDatabaseMissing('users', ['id' => $student->id]);
    }

    public function test_search_users_by_name_or_email_preserves_role_and_pagination(): void
    {
        $admin = $this->admin();
        $matching = User::factory()->create(['name' => 'Alex Student', 'email' => 'alex@example.test']);
        $other = User::factory()->create(['name' => 'Other Student', 'email' => 'other@example.test']);
        $admin->name = 'Alex Admin';
        $admin->save();

        $this->actingAs($admin)->get('/admin/users?role=student&search=alex')
            ->assertOk()->assertSee($matching->email)->assertDontSee($admin->email)->assertDontSee($other->email)
            ->assertSee('name="role" value="student"', false);
        $this->get('/admin/users?role=admin&search=alex')->assertOk()->assertSee($admin->email)->assertDontSee($matching->email);
        $this->get('/admin/users?role=student&search=EXAMPLE.TEST')->assertOk()->assertSee($matching->name)->assertSee($other->name);
        $this->get('/admin/users?role=student&search=missing')->assertSee('No matching users found.');
        $this->get('/admin/users?role=student&search=%25')->assertSee('No matching users found.');

        for ($i = 0; $i < 21; $i++) {
            User::factory()->create(['name' => 'Match '.$i]);
        }
        $this->get('/admin/users?role=student&search=Match')->assertSee('search=Match', false)->assertSee('role=student', false);
    }

    public function test_student_cannot_access_user_management(): void
    {
        $student = User::factory()->create();
        $this->actingAs($student)->get('/admin/users')->assertForbidden();
        $this->post('/admin/users/create/admin', [])->assertForbidden();
        $this->patch('/admin/users/'.$student->id, [])->assertForbidden();
        $this->delete('/admin/users/'.$student->id)->assertForbidden();
    }
}
