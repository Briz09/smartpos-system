<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Chef Accounts</h1>
                    <p class="text-sm text-gray-500">Manage kitchen staff user accounts.</p>
                </div>

                <a href="{{ route('chefs.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow">
                    + Add Chef
                </a>
            </div>

            <div class="bg-white shadow rounded-xl p-5 mb-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="text" name="search"
                        value="{{ request('search') }}"
                        placeholder="Search name or email..."
                        class="border-gray-300 rounded-lg shadow-sm w-full">

                    <select name="status" class="border-gray-300 rounded-lg shadow-sm w-full">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    <div class="flex gap-2">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">Filter</button>
                        <a href="{{ route('chefs.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Reset</a>
                    </div>
                </form>
            </div>

            @if(session('success'))
                <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-xl overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left">Name</th>
                            <th class="px-4 py-3 text-left">Email</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($chefs as $chef)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">{{ $chef->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $chef->email }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                                        {{ $chef->status === 'active'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-gray-200 text-gray-600' }}">
                                        {{ ucfirst($chef->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('chefs.edit', $chef) }}"
                                           class="bg-blue-500 text-white px-3 py-1 rounded-lg text-xs">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('chefs.toggle-status', $chef) }}">
                                            @csrf
                                            @method('PATCH')

                                            <button class="px-3 py-1 text-xs rounded-lg
                                                {{ $chef->status === 'active'
                                                    ? 'bg-yellow-500 text-white'
                                                    : 'bg-green-600 text-white' }}">
                                                {{ $chef->status === 'active' ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('chefs.destroy', $chef) }}"
                                              onsubmit="return confirm('Delete this chef account?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="bg-red-600 text-white px-3 py-1 rounded-lg text-xs">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-6 text-gray-500">
                                    No chef accounts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>