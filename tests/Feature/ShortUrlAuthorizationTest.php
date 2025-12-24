<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Role;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortUrlAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function seedRoles(): void
    {
        Role::query()->create(['name' => Role::SUPER_ADMIN]);
        Role::query()->create(['name' => Role::ADMIN]);
        Role::query()->create(['name' => Role::MEMBER]);
        Role::query()->create(['name' => Role::SALES]);
        Role::query()->create(['name' => Role::MANAGER]);
    }

    private function makeUserWithRole(string $roleName, ?Company $company = null): User
    {
        $user = User::factory()->create([
            'company_id' => $company?->id,
        ]);

        $roleId = Role::query()->where('name', $roleName)->value('id');
        $user->roles()->attach($roleId);

        return $user;
    }

    public function test_admin_cannot_create_short_urls(): void
    {
        $this->seedRoles();

        $company = Company::query()->create(['name' => 'C1']);
        $admin = $this->makeUserWithRole(Role::ADMIN, $company);

        $this->actingAs($admin)
            ->post(route('short-urls.store'), ['original_url' => 'https://example.com'])
            ->assertForbidden();
    }

    public function test_member_cannot_create_short_urls(): void
    {
        $this->seedRoles();

        $company = Company::query()->create(['name' => 'C1']);
        $member = $this->makeUserWithRole(Role::MEMBER, $company);

        $this->actingAs($member)
            ->post(route('short-urls.store'), ['original_url' => 'https://example.com'])
            ->assertForbidden();
    }

    public function test_superadmin_cannot_create_short_urls(): void
    {
        $this->seedRoles();

        $superAdmin = $this->makeUserWithRole(Role::SUPER_ADMIN, null);

        $this->actingAs($superAdmin)
            ->post(route('short-urls.store'), ['original_url' => 'https://example.com'])
            ->assertForbidden();
    }

    public function test_admin_can_only_see_short_urls_not_created_in_their_company(): void
    {
        $this->seedRoles();

        $companyA = Company::query()->create(['name' => 'A']);
        $companyB = Company::query()->create(['name' => 'B']);

        $adminA = $this->makeUserWithRole(Role::ADMIN, $companyA);

        $creatorA = $this->makeUserWithRole(Role::SALES, $companyA);
        $creatorB = $this->makeUserWithRole(Role::SALES, $companyB);

        $urlA = ShortUrl::query()->create([
            'company_id' => $companyA->id,
            'created_by_user_id' => $creatorA->id,
            'code' => 'aaaaaaa',
            'original_url' => 'https://a.example.com',
            'active' => true,
        ]);

        $urlB = ShortUrl::query()->create([
            'company_id' => $companyB->id,
            'created_by_user_id' => $creatorB->id,
            'code' => 'bbbbbbb',
            'original_url' => 'https://b.example.com',
            'active' => true,
        ]);

        $response = $this->actingAs($adminA)->get(route('short-urls.index'));
        $response->assertOk();
        $response->assertDontSee($urlA->code);
        $response->assertSee($urlB->code);
    }

    public function test_member_can_only_see_short_urls_not_created_by_themselves(): void
    {
        $this->seedRoles();

        $company = Company::query()->create(['name' => 'A']);

        $member = $this->makeUserWithRole(Role::MEMBER, $company);
        $other = $this->makeUserWithRole(Role::SALES, $company);

        $selfUrl = ShortUrl::query()->create([
            'company_id' => $company->id,
            'created_by_user_id' => $member->id,
            'code' => 'selfurl',
            'original_url' => 'https://self.example.com',
            'active' => true,
        ]);

        $otherUrl = ShortUrl::query()->create([
            'company_id' => $company->id,
            'created_by_user_id' => $other->id,
            'code' => 'other01',
            'original_url' => 'https://other.example.com',
            'active' => true,
        ]);

        $response = $this->actingAs($member)->get(route('short-urls.index'));
        $response->assertOk();
        $response->assertDontSee($selfUrl->code);
        $response->assertSee($otherUrl->code);
    }

    public function test_short_urls_are_not_publicly_resolvable_and_redirect_when_authenticated(): void
    {
        $this->seedRoles();

        $company = Company::query()->create(['name' => 'A']);
        $creator = $this->makeUserWithRole(Role::SALES, $company);

        $shortUrl = ShortUrl::query()->create([
            'company_id' => $company->id,
            'created_by_user_id' => $creator->id,
            'code' => 'redir01',
            'original_url' => 'https://redirect.example.com',
            'active' => true,
        ]);

        $this->get(route('short-urls.resolve', $shortUrl->code))
            ->assertRedirect(route('login'));

        $this->actingAs($creator)
            ->get(route('short-urls.resolve', $shortUrl->code))
            ->assertRedirect('https://redirect.example.com');
    }
}
