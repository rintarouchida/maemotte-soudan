<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_シーダーで作った管理者がログインできる(): void
    {
        config(['admin.email' => 'admin@example.com', 'admin.password' => 'secret-password']);
        $this->seed(AdminSeeder::class);
        $this->seed(AdminSeeder::class);

        $this->assertDatabaseCount('users', 1);

        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'secret-password'])
            ->assertRedirect('/admin/bookings');

        $this->assertAuthenticated();
    }

    public function test_パスワードが違うとログインできない(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertSessionHasErrors(['email' => 'メールアドレスまたはパスワードが正しくありません。']);

        $this->assertGuest();
    }

    public function test_失敗が続くと正しいパスワードでも一時的にログインできない(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $ignored) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password']);
        }

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('一時的に制限しています', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_ログアウトするとログイン画面へ移動する(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    #[DataProvider('adminUrls')]
    public function test_未ログインでは管理画面に入れない(string $url): void
    {
        $this->get($url)->assertRedirect('/login');
    }

    #[DataProvider('adminUrls')]
    public function test_ログインすると管理画面を開ける(string $url): void
    {
        $this->actingAs(User::factory()->create())->get($url)->assertOk();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function adminUrls(): array
    {
        return [
            '予約一覧' => ['/admin/bookings'],
            '受付枠の設定' => ['/admin/slots'],
        ];
    }

    public function test_ログイン済みでログイン画面を開くと予約一覧へ移動する(): void
    {
        $this->actingAs(User::factory()->create())->get('/login')->assertRedirect('/admin/bookings');
    }

    #[DataProvider('removedUrls')]
    public function test_削除した機能のurlは存在しない(string $url): void
    {
        $this->actingAs(User::factory()->create())->get($url)->assertNotFound();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function removedUrls(): array
    {
        return [
            '新規登録' => ['/register'],
            'パスワード再設定' => ['/forgot-password'],
            'メール確認' => ['/email/verify'],
            'パスワード確認' => ['/user/confirm-password'],
            '2要素認証' => ['/two-factor-challenge'],
            '設定画面' => ['/settings/profile'],
            'ダッシュボード' => ['/dashboard'],
        ];
    }
}
