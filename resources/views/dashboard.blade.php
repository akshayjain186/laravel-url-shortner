<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">{{ session('status') }}</div>
                </div>
            @endif

            @if (auth()->user()->isSuperAdmin())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 flex items-center justify-between">
                        <div class="font-semibold">Clients / Companies</div>
                        @can('invite-admin-new-company')
                            <a href="{{ route('invitations.admin-new-company.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded">Invite</a>
                        @endcan
                    </div>

                    <div class="p-6 text-gray-900">
                        <table class="min-w-full">
                            <thead>
                                <tr>
                                    <th class="text-left">Company</th>
                                    <th class="text-left">Users</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (($companies ?? []) as $company)
                                    <tr>
                                        <td class="py-2">{{ $company->name }}</td>
                                        <td class="py-2">{{ $company->users_count }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 flex items-center justify-between">
                        <div class="font-semibold">Generated Short URLs</div>
                        @can('short-urls.viewAny')
                            <a href="{{ route('short-urls.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded">View All</a>
                        @endcan
                    </div>

                    <div class="p-6 text-gray-900">
                        <table class="min-w-full">
                            <thead>
                                <tr>
                                    <th class="text-left">Short Code</th>
                                    <th class="text-left">Original URL</th>
                                    <th class="text-left">Created By</th>
                                    <th class="text-left">Company</th>
                                    <th class="text-left">Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (($shortUrls ?? []) as $shortUrl)
                                    <tr>
                                        <td class="py-2"><a href="{{ route('short-urls.resolve', $shortUrl->code) }}">{{ $shortUrl->code }}</a></td>
                                        <td class="py-2">{{ $shortUrl->original_url }}</td>
                                        <td class="py-2">{{ $shortUrl->createdBy?->name }}</td>
                                        <td class="py-2">{{ $shortUrl->company?->name }}</td>
                                        <td class="py-2">{{ $shortUrl->created_at?->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @can('short-urls.create')
                            <div class="mt-4">
                                <a href="{{ route('short-urls.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded">Generate</a>
                            </div>
                        @endcan
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 flex items-center justify-between">
                        <div class="font-semibold">Team Members</div>
                        @can('invite-user-own-company', \App\Models\Role::MEMBER)
                            <a href="{{ route('invitations.member.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded">Invite</a>
                        @endcan
                    </div>

                    <div class="p-6 text-gray-900">
                        <table class="min-w-full">
                            <thead>
                                <tr>
                                    <th class="text-left">Name</th>
                                    <th class="text-left">Email</th>
                                    <th class="text-left">Roles</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (($teamMembers ?? []) as $member)
                                    <tr>
                                        <td class="py-2">{{ $member->name }}</td>
                                        <td class="py-2">{{ $member->email }}</td>
                                        <td class="py-2">{{ $member->roles->pluck('name')->join(', ') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
