<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_index_is_displayed(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/settings')->assertOk();
    }

    public function test_notifications_page_is_displayed(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/settings/notifications')->assertOk();
    }

    public function test_notification_preferences_can_be_updated(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/settings/notifications', [
            'notifications_follow' => '1',
            'notifications_like' => '0',
            'notifications_comment' => '1',
            'notifications_message' => '0',
            'notifications_repost' => '1',
        ]);

        $response->assertRedirect(route('settings.notifications'));

        $user->refresh();

        $this->assertTrue($user->preferences['notifications']['follow']);
        $this->assertFalse($user->preferences['notifications']['like']);
        $this->assertFalse($user->preferences['notifications']['message']);
    }

    public function test_content_page_is_displayed(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/settings/content')->assertOk();
    }

    public function test_content_preferences_can_be_updated(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/settings/content', [
            'liked_videos_public' => '1',
            'allow_messages' => '0',
        ]);

        $response->assertRedirect(route('settings.content'));

        $user->refresh();

        $this->assertTrue($user->liked_videos_public);
        $this->assertFalse($user->preferences['content']['allow_messages']);
    }

    public function test_account_page_is_displayed(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/settings/account')->assertOk();
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = Livewire::test('settings.delete-user-form')
            ->set('password', 'password')
            ->call('deleteUser');

        $response
            ->assertHasNoErrors()
            ->assertRedirect('/');

        $this->assertNull($user->fresh());
        $this->assertFalse(auth()->check());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = Livewire::test('settings.delete-user-form')
            ->set('password', 'wrong-password')
            ->call('deleteUser');

        $response->assertHasErrors(['password']);

        $this->assertNotNull($user->fresh());
    }
}
