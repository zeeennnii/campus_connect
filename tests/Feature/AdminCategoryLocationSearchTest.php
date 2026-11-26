<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminCategoryLocationSearchTest extends TestCase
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

        foreach (['categories', 'locations'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('location_id');
        });
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->role = 'admin';
        $user->save();

        return $user;
    }

    public function test_admin_can_search_categories_and_locations_by_name(): void
    {
        foreach (['categories', 'locations'] as $table) {
            DB::table($table)->insert([
                ['name' => 'Main Hall'],
                ['name' => 'Open Field'],
                ['name' => 'Room 0'],
            ]);
        }

        $this->actingAs($this->admin());
        foreach (['categories', 'locations'] as $type) {
            $this->get('/admin/'.$type.'?search=main')
                ->assertOk()->assertSee('Main Hall')->assertDontSee('Open Field')
                ->assertSee('value="main"', false)->assertSee('Clear');
            $this->get('/admin/'.$type.'?search=0')
                ->assertOk()->assertSee('Room 0')->assertDontSee('Open Field');
            $this->get('/admin/'.$type.'?search=missing')
                ->assertOk()->assertSee('No matching '.$type.' found.');
            $this->get('/admin/'.$type)
                ->assertOk()->assertSee('Main Hall')->assertSee('Open Field')->assertSee('Room 0');
        }
    }

    public function test_search_treats_wildcard_characters_as_text(): void
    {
        foreach (['categories', 'locations'] as $table) {
            DB::table($table)->insert([['name' => '100% Fun'], ['name' => 'Ordinary']]);
        }

        $this->actingAs($this->admin());
        foreach (['categories', 'locations'] as $type) {
            $this->get('/admin/'.$type.'?search=%25')
                ->assertOk()->assertSee('100% Fun')->assertDontSee('Ordinary');
            $this->get('/admin/'.$type.'?search=_')
                ->assertOk()->assertSee('No matching '.$type.' found.');
        }
    }

    public function test_admin_can_add_category_and_location_with_descriptions(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/categories', ['name' => 'Arts', 'description' => 'Creative activities'])->assertSessionHasNoErrors();
        $this->post('/admin/locations', ['name' => 'Main Hall', 'description' => 'First floor'])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('categories', ['name' => 'Arts', 'description' => 'Creative activities']);
        $this->assertDatabaseHas('locations', ['name' => 'Main Hall', 'description' => 'First floor']);
    }

    public function test_invalid_add_reopens_the_correct_modal_with_input(): void
    {
        $this->actingAs($this->admin());
        foreach (['categories' => 'category', 'locations' => 'location'] as $plural => $singular) {
            DB::table($plural)->insert(['name' => 'Duplicate']);
            $this->followingRedirects()->from('/admin/'.$plural)->post('/admin/'.$plural, [
                '_form' => 'add-'.$singular,
                'name' => 'Duplicate',
                'description' => 'Retained description',
            ])->assertOk()
                ->assertSee('style="display: block;"', false)
                ->assertSee('Retained description')
                ->assertSee('name="search"', false);
        }
    }

    public function test_student_cannot_access_search_pages(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/categories?search=arts')->assertForbidden();
        $this->get('/admin/locations?search=hall')->assertForbidden();
    }
}
