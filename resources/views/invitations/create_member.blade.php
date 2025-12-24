<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Invite Member
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('invitations.member.store') }}">
                        @csrf

                        <div>
                            <x-input-label for="email" :value="__('Member Email')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" value="{{ old('email') }}" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="role" :value="__('Role')" />
                            <select id="role" name="role" class="block mt-1 w-full" required>
                                <option value="{{ \App\Models\Role::MEMBER }}" {{ old('role') === \App\Models\Role::MEMBER ? 'selected' : '' }}>{{ \App\Models\Role::MEMBER }}</option>
                                <option value="{{ \App\Models\Role::ADMIN }}" {{ old('role') === \App\Models\Role::ADMIN ? 'selected' : '' }}>{{ \App\Models\Role::ADMIN }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('role')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-primary-button>
                                Create Invitation
                            </x-primary-button>
                        </div>
                    </form>

                    @if (session('status'))
                        <div class="mt-4">{{ session('status') }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
