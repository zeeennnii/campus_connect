<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organizer_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('location_id');
            $table->string('title');
            $table->text('description');
            $table->date('event_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('capacity');
            $table->string('status');
        });
        Schema::create('event_participants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamp('joined_at')->nullable();
        });
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->role = 'admin';
        $user->save();

        return $user;
    }

    public function test_admin_dashboard_shows_rankings_without_removed_sections(): void
    {
        $admin = $this->admin();
        User::factory()->create();
        DB::table('categories')->insert(['id' => 1, 'name' => 'Arts']);
        DB::table('locations')->insert(['id' => 1, 'name' => 'Hall']);
        DB::table('events')->insert([
            'organizer_id' => $admin->id, 'category_id' => 1, 'location_id' => 1,
            'title' => 'Event', 'description' => 'Details', 'event_date' => '2099-01-01',
            'start_time' => '10:00', 'end_time' => '11:00', 'capacity' => 10, 'status' => 'open',
        ]);

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertViewHas('stats', fn ($stats) => (int) $stats['users'] === 2 && (int) $stats['events'] === 1 && (int) $stats['upcoming'] === 1 && (int) $stats['registrations'] === 0)
            ->assertSee('Total users')->assertSee('Total events')->assertSee('Upcoming open')->assertSee('Event registrations')
            ->assertViewHas('categoriesCount', 1)
            ->assertSee('Top categories')
            ->assertSee('Top locations')
            ->assertSee('Hall')
            ->assertSee('conic-gradient(#1769e0 0% 100%, #1769e0 100% 100%)', false)
            ->assertDontSee('Events by status')
            ->assertDontSee('Next open events')
            ->assertDontSee('Overview');
    }

    public function test_dashboard_event_status_counts_cover_all_events_and_only_current_user(): void
    {
        $student = User::factory()->create();
        $other = User::factory()->create();
        DB::table('categories')->insert(['id' => 1, 'name' => 'Arts']);
        DB::table('locations')->insert(['id' => 1, 'name' => 'Hall']);

        foreach (array_merge(array_fill(0, 13, 'open'), ['completed', 'cancelled']) as $status) {
            DB::table('events')->insert([
                'organizer_id' => $student->id, 'category_id' => 1, 'location_id' => 1,
                'title' => 'Student event', 'description' => 'Details', 'event_date' => '2099-01-01',
                'start_time' => '10:00', 'end_time' => '11:00', 'capacity' => 10, 'status' => $status,
            ]);
        }
        DB::table('events')->insert([
            'organizer_id' => $other->id, 'category_id' => 1, 'location_id' => 1,
            'title' => 'Other event', 'description' => 'Details', 'event_date' => '2099-01-01',
            'start_time' => '10:00', 'end_time' => '11:00', 'capacity' => 10, 'status' => 'completed',
        ]);

        $this->actingAs($student)->get('/dashboard')
            ->assertOk()
            ->assertViewHas('eventStatuses', fn ($counts) => (int) $counts->sum() === 15 && (int) $counts['open'] === 13 && (int) $counts['completed'] === 1 && (int) $counts['cancelled'] === 1)
            ->assertSee('Your events by status')
            ->assertDontSee('Other event');
        $this->actingAs($other)->get('/dashboard')->assertViewHas('eventStatuses', fn ($counts) => (int) $counts->sum() === 1);
        $this->actingAs($student)->get('/events/created?page=2')->assertOk()->assertDontSee('Your events by status');
    }

    public function test_event_details_back_link_returns_to_its_source(): void
    {
        $student = User::factory()->create();
        DB::table('categories')->insert(['id' => 1, 'name' => 'Arts']);
        DB::table('locations')->insert(['id' => 1, 'name' => 'Hall']);
        DB::table('events')->insert([
            'id' => 1, 'organizer_id' => $student->id, 'category_id' => 1, 'location_id' => 1,
            'title' => 'Art club', 'description' => 'Details', 'event_date' => '2099-01-01',
            'start_time' => '10:00', 'end_time' => '11:00', 'capacity' => 10, 'status' => 'open',
        ]);
        DB::table('event_participants')->insert(['event_id' => 1, 'user_id' => $student->id]);

        $this->actingAs($student)->get('/events/joined')
            ->assertOk()->assertSee(route('events.show', ['event' => 1, 'from' => 'joined']), false);
        $this->get('/events/1?from=joined')->assertOk()->assertSee('href="'.route('events.joined').'" class="back-link"', false);
        $this->get('/events/1?from=created')->assertOk()->assertSee('href="'.route('events.created').'" class="back-link"', false);
        $this->get('/events/1')->assertOk()->assertSee('href="'.route('events.index').'" class="back-link"', false);
    }
    public function test_top_event_counts_and_student_leaderboard_are_ranked_and_limited(): void
    {
        $admin = $this->admin();
        DB::table('categories')->insert([
            ['id' => 1, 'name' => 'Arts'],
            ['id' => 2, 'name' => 'Sports'],
            ['id' => 3, 'name' => 'Empty category'],
        ]);
        DB::table('locations')->insert([
            ['id' => 1, 'name' => 'Hall'],
            ['id' => 2, 'name' => 'Park'],
            ['id' => 3, 'name' => 'Empty location'],
        ]);

        for ($number = 1; $number <= 12; $number++) {
            $student = User::factory()->create(['name' => sprintf('Student %02d', $number)]);
            for ($eventNumber = 1; $eventNumber <= $number; $eventNumber++) {
                DB::table('events')->insert([
                    'organizer_id' => $student->id,
                    'category_id' => $number === 1 ? 2 : 1,
                    'location_id' => $number === 1 ? 2 : 1,
                    'title' => 'Student event',
                    'description' => 'Details',
                    'event_date' => '2026-01-01',
                    'start_time' => '10:00',
                    'end_time' => '11:00',
                    'capacity' => 10,
                    'status' => $eventNumber === 1 ? 'cancelled' : 'open',
                ]);
            }
        }

        DB::table('events')->insert([
            'organizer_id' => $admin->id,
            'category_id' => 1,
            'location_id' => 1,
            'title' => 'Admin event',
            'description' => 'Details',
            'event_date' => '2026-01-01',
            'start_time' => '10:00',
            'end_time' => '11:00',
            'capacity' => 10,
            'status' => 'open',
        ]);

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertViewHas('topCategories', fn ($items) => $items->pluck('name')->all() === ['Arts', 'Sports'] && $items->first()->events_count === 78)
            ->assertViewHas('topLocations', fn ($items) => $items->pluck('name')->all() === ['Hall', 'Park'] && $items->first()->events_count === 78)
            ->assertViewHas('topStudents', fn ($items) => $items->count() === 10 && $items->first()->name === 'Student 12' && $items->first()->organized_events_count === 12 && $items->last()->name === 'Student 03')
            ->assertSee('Top categories')
            ->assertSee('Top locations')
            ->assertSee('Top student organizers')
            ->assertDontSee('Empty category')
            ->assertDontSee('Empty location')
            ->assertDontSee('Student 02');
    }

    public function test_equal_counts_are_ordered_by_name(): void
    {
        $admin = $this->admin();
        $zara = User::factory()->create(['name' => 'Zara']);
        $alex = User::factory()->create(['name' => 'Alex']);
        DB::table('categories')->insert([['id' => 1, 'name' => 'Zoology'], ['id' => 2, 'name' => 'Arts']]);
        DB::table('locations')->insert([['id' => 1, 'name' => 'Park'], ['id' => 2, 'name' => 'Hall']]);

        foreach ([[$zara, 1, 1], [$alex, 2, 2]] as [$organizer, $category, $location]) {
            DB::table('events')->insert([
                'organizer_id' => $organizer->id, 'category_id' => $category, 'location_id' => $location,
                'title' => 'Event', 'description' => 'Details', 'event_date' => '2026-01-01',
                'start_time' => '10:00', 'end_time' => '11:00', 'capacity' => 10, 'status' => 'open',
            ]);
        }

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertViewHas('topCategories', fn ($items) => $items->pluck('name')->all() === ['Arts', 'Zoology'])
            ->assertViewHas('topLocations', fn ($items) => $items->pluck('name')->all() === ['Hall', 'Park'])
            ->assertViewHas('topStudents', fn ($items) => $items->pluck('name')->all() === ['Alex', 'Zara']);
    }

    public function test_admin_can_search_events_and_search_survives_pagination(): void
    {
        $admin = $this->admin();
        DB::table('categories')->insert(['id' => 1, 'name' => 'Arts']);
        DB::table('locations')->insert(['id' => 1, 'name' => 'Hall']);
        for ($i = 0; $i < 16; $i++) {
            DB::table('events')->insert([
                'organizer_id' => $admin->id, 'category_id' => 1, 'location_id' => 1,
                'title' => 'Workshop '.$i, 'description' => 'Details', 'event_date' => '2099-01-01',
                'start_time' => '10:00', 'end_time' => '11:00', 'capacity' => 10, 'status' => 'open',
            ]);
        }
        DB::table('events')->insert([
            'organizer_id' => $admin->id, 'category_id' => 1, 'location_id' => 1,
            'title' => 'Other event', 'description' => 'Details', 'event_date' => '2099-01-01',
            'start_time' => '10:00', 'end_time' => '11:00', 'capacity' => 10, 'status' => 'open',
        ]);

        $this->actingAs($admin)->get('/admin/events?search=WORKSHOP')
            ->assertOk()->assertSee('Workshop')->assertDontSee('Other event')->assertSee('search=WORKSHOP', false);
        $this->get('/admin/events?search=missing')->assertSee('No matching events found.');
        $this->get('/admin/events?search=%25')->assertSee('No matching events found.');
        $this->get('/admin/events')->assertSee('Other event');
    }

    public function test_empty_dashboard_and_admin_event_details(): void
    {
        $admin = $this->admin();
        $student = User::factory()->create();
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('No events recorded yet.')->assertSee('No student-organized events yet.');

        DB::table('categories')->insert(['id' => 1, 'name' => 'Arts']);
        DB::table('locations')->insert(['id' => 1, 'name' => 'Hall']);
        DB::table('events')->insert([
            'id' => 1, 'organizer_id' => $student->id, 'category_id' => 1, 'location_id' => 1,
            'title' => 'Art club', 'description' => 'Painting', 'event_date' => '2099-01-01',
            'start_time' => '10:00', 'end_time' => '11:00', 'capacity' => 10, 'status' => 'open',
        ]);
        DB::table('event_participants')->insert(['event_id' => 1, 'user_id' => $admin->id]);

        $this->get('/admin/events')->assertOk()->assertSee('View Details')->assertSee(route('admin.events.show', 1));
        $this->get('/admin/events/1')->assertOk()->assertSee('Art club')->assertSee('Painting')->assertSee('Hall')->assertSee($admin->name)->assertSee(route('admin.events.index'));
        $this->get('/admin/events/999')->assertNotFound();
        $this->actingAs($student)->get('/admin/events/1')->assertForbidden();
    }
}
