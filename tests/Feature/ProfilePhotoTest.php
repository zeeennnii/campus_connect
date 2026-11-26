<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class ProfilePhotoTest extends TestCase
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

        Storage::fake('public');
    }

    public function test_user_can_upload_replace_and_view_a_profile_photo(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'photo' => UploadedFile::fake()->image('first.jpg'),
        ])->assertRedirect('/profile')->assertSessionHasNoErrors();

        $firstPath = $user->refresh()->profile_photo_path;
        Storage::disk('public')->assertExists($firstPath);
        $this->get(route('profile.photo', $user))->assertOk();
        $this->get('/profile')->assertSee(route('profile.photo', $user));

        $this->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'photo' => UploadedFile::fake()->image('second.png'),
        ])->assertRedirect('/profile')->assertSessionHasNoErrors();

        $secondPath = $user->refresh()->profile_photo_path;
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        $this->patch('/profile', ['name' => $user->name, 'email' => $user->email])
            ->assertRedirect('/profile')->assertSessionHasNoErrors();
        $this->assertSame($secondPath, $user->refresh()->profile_photo_path);
    }

    public function test_participant_photo_and_initial_fallback_appear_on_event(): void
    {
        $organizer = User::factory()->create();
        $participant = User::factory()->create();
        $participant->profile_photo_path = 'profile-photos/example.jpg';
        $guest = User::factory()->create(['name' => 'Zara']);
        $event = (new Event)->forceFill([
            'id' => 10,
            'organizer_id' => $organizer->id,
            'title' => 'Study group',
            'event_date' => '2099-01-01',
            'start_time' => '10:00',
            'end_time' => '11:00',
            'status' => 'open',
            'capacity' => 10,
            'participants_count' => 2,
        ]);
        $event->setRelation('organizer', $organizer);
        $event->setRelation('participants', collect([$participant, $guest]));
        $event->setRelation('category', null);
        $event->setRelation('location', null);
        $this->actingAs($organizer);

        $html = view('student.events.show', ['event' => $event, 'hasJoined' => false, 'errors' => new ViewErrorBag])->render();

        $this->assertStringContainsString(route('profile.photo', $participant), $html);
        $this->assertStringContainsString('participant-avatar">Z</span>', $html);
    }

    public function test_invalid_photo_is_rejected_and_missing_photo_returns_not_found(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('profile.photo', $user))->assertNotFound();
        $this->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'photo' => UploadedFile::fake()->create('document.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('photo');
        $this->assertNull($user->refresh()->profile_photo_path);
    }
}
