<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Short URLs
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('status'))
                        <div class="mb-4">{{ session('status') }}</div>
                    @endif

                    <div class="mb-4 flex items-center justify-between gap-4">
                        <form method="GET" action="{{ route('short-urls.index') }}" class="flex-1">
                            <x-text-input
                                id="q"
                                class="block w-full"
                                type="text"
                                name="q"
                                value="{{ $search ?? '' }}"
                                placeholder="Search URLs..."
                            />
                        </form>

                        @can('short-urls.create')
                            <a href="{{ route('short-urls.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded">
                                Create Short URL
                            </a>
                        @endcan
                    </div>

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
                            @foreach ($shortUrls as $shortUrl)
                                <tr>
                                    <td class="py-2">
                                        <a href="{{ route('short-urls.resolve', $shortUrl->code) }}">{{ $shortUrl->code }}</a>
                                    </td>
                                    <td class="py-2">{{ $shortUrl->original_url }}</td>
                                    <td class="py-2">{{ $shortUrl->createdBy?->name }}</td>
                                    <td class="py-2">{{ $shortUrl->company?->name }}</td>
                                    <td class="py-2">{{ $shortUrl->created_at?->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $shortUrls->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
