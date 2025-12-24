<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Role;
use App\Models\ShortUrl;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('roles')->upsert(
            [
                ['name' => Role::SUPER_ADMIN],
                ['name' => Role::ADMIN],
                ['name' => Role::MEMBER],
                ['name' => Role::SALES],
                ['name' => Role::MANAGER],
            ],
            ['name'],
            ['name'],
        );

        $now = now()->toDateTimeString();

        $superAdmins = [
            ['name' => 'Super Admin', 'email' => 'superadmin@example.com'],
            ['name' => 'Example SuperAdmin', 'email' => 'example@gmail.com'],
        ];

        foreach ($superAdmins as $sa) {
            DB::statement(
                'INSERT OR IGNORE INTO users (name, email, password, remember_token, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?)',
                [$sa['name'], $sa['email'], Hash::make('password'), Str::random(10), $now, $now]
            );

            DB::table('users')
                ->where('email', $sa['email'])
                ->whereNull('email_verified_at')
                ->update(['email_verified_at' => $now, 'updated_at' => $now]);

            $userId = DB::table('users')->where('email', $sa['email'])->value('id');
            $roleId = DB::table('roles')->where('name', Role::SUPER_ADMIN)->value('id');

            if ($userId && $roleId) {
                DB::statement(
                    'INSERT OR IGNORE INTO role_user (user_id, role_id, created_at, updated_at) VALUES (?, ?, ?, ?)',
                    [$userId, $roleId, $now, $now]
                );
            }
        }

        DB::table('companies')->upsert(
            [
                ['name' => 'System Company'],
                ['name' => 'Alpha Co'],
                ['name' => 'Beta Co'],
            ],
            ['name'],
            ['name'],
        );

        $alphaCompanyId = DB::table('companies')->where('name', 'Alpha Co')->value('id');
        $betaCompanyId = DB::table('companies')->where('name', 'Beta Co')->value('id');

        $seedUsers = [
            ['name' => 'Sales Alpha', 'email' => 'sales.alpha@example.com', 'company_id' => $alphaCompanyId, 'role' => Role::SALES],
            ['name' => 'Manager Alpha', 'email' => 'manager.alpha@example.com', 'company_id' => $alphaCompanyId, 'role' => Role::MANAGER],
            ['name' => 'Sales Beta', 'email' => 'sales.beta@example.com', 'company_id' => $betaCompanyId, 'role' => Role::SALES],
            ['name' => 'Manager Beta', 'email' => 'manager.beta@example.com', 'company_id' => $betaCompanyId, 'role' => Role::MANAGER],
        ];

        foreach ($seedUsers as $u) {
            if (! $u['company_id']) {
                continue;
            }

            DB::statement(
                'INSERT OR IGNORE INTO users (company_id, name, email, password, remember_token, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$u['company_id'], $u['name'], $u['email'], Hash::make('password'), Str::random(10), $now, $now]
            );

            DB::table('users')
                ->where('email', $u['email'])
                ->whereNull('email_verified_at')
                ->update(['email_verified_at' => $now, 'updated_at' => $now]);

            $seedUserId = DB::table('users')->where('email', $u['email'])->value('id');
            $seedRoleId = DB::table('roles')->where('name', $u['role'])->value('id');

            if ($seedUserId && $seedRoleId) {
                DB::statement(
                    'INSERT OR IGNORE INTO role_user (user_id, role_id, created_at, updated_at) VALUES (?, ?, ?, ?)',
                    [$seedUserId, $seedRoleId, $now, $now]
                );
            }
        }

        $salesAlphaId = DB::table('users')->where('email', 'sales.alpha@example.com')->value('id');
        $managerAlphaId = DB::table('users')->where('email', 'manager.alpha@example.com')->value('id');
        $salesBetaId = DB::table('users')->where('email', 'sales.beta@example.com')->value('id');
        $managerBetaId = DB::table('users')->where('email', 'manager.beta@example.com')->value('id');

        $shortUrls = [
            ['code' => 'g001', 'original_url' => 'https://google.com', 'company_id' => $alphaCompanyId, 'created_by_user_id' => $salesAlphaId],
            ['code' => 'l001', 'original_url' => 'https://laravel.com', 'company_id' => $alphaCompanyId, 'created_by_user_id' => $managerAlphaId],
            ['code' => 'gh01', 'original_url' => 'https://github.com', 'company_id' => $betaCompanyId, 'created_by_user_id' => $salesBetaId],
            ['code' => 'so01', 'original_url' => 'https://stackoverflow.com', 'company_id' => $betaCompanyId, 'created_by_user_id' => $managerBetaId],
            ['code' => 'yt01', 'original_url' => 'https://youtube.com', 'company_id' => $alphaCompanyId, 'created_by_user_id' => $salesAlphaId],
            ['code' => 'fb01', 'original_url' => 'https://facebook.com', 'company_id' => $betaCompanyId, 'created_by_user_id' => $managerBetaId],
            ['code' => 'tw01', 'original_url' => 'https://twitter.com', 'company_id' => $alphaCompanyId, 'created_by_user_id' => $managerAlphaId],
            ['code' => 'ln01', 'original_url' => 'https://linkedin.com', 'company_id' => $betaCompanyId, 'created_by_user_id' => $salesBetaId],
        ];

        $dummyDomains = [
            'https://example.com',
            'https://docs.example.com',
            'https://news.example.com',
            'https://blog.example.com',
            'https://shop.example.com',
            'https://status.example.com',
        ];

        for ($i = 1; $i <= 60; $i++) {
            $suffix = str_pad((string) $i, 3, '0', STR_PAD_LEFT);

            $shortUrls[] = [
                'code' => 'a'.$suffix,
                'original_url' => $dummyDomains[$i % count($dummyDomains)].'/alpha/'.$suffix,
                'company_id' => $alphaCompanyId,
                'created_by_user_id' => ($i % 2 === 0) ? $salesAlphaId : $managerAlphaId,
            ];

            $shortUrls[] = [
                'code' => 'b'.$suffix,
                'original_url' => $dummyDomains[$i % count($dummyDomains)].'/beta/'.$suffix,
                'company_id' => $betaCompanyId,
                'created_by_user_id' => ($i % 2 === 0) ? $salesBetaId : $managerBetaId,
            ];
        }

        foreach ($shortUrls as $s) {
            if (! $s['company_id'] || ! $s['created_by_user_id']) {
                continue;
            }

            DB::statement(
                'INSERT OR IGNORE INTO short_urls (company_id, created_by_user_id, code, original_url, active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$s['company_id'], $s['created_by_user_id'], $s['code'], $s['original_url'], 1, $now, $now]
            );
        }
    }
}
