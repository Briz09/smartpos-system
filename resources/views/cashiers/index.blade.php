<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Cashier Accounts</h1>
                    <p class="text-sm text-gray-500">Manage and monitor cashier users.</p>
                </div>

                <a href="{{ route('cashiers.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow">
                    + Add Cashier
                </a>
            </div>

            <!-- Filters -->
            <div class="bg-white shadow rounded-xl p-5 mb-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <input type="text" name="search"
                        value="{{ request('search') }}"
                        placeholder="Search name or email..."
                        class="border-gray-300 rounded-lg shadow-sm w-full">

                    <select name="status" class="border-gray-300 rounded-lg shadow-sm w-full">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option>
                        <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Inactive</option>
                    </select>

                    <div class="flex gap-2">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">Filter</button>
                        <a href="{{ route('cashiers.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Reset</a>
                    </div>

                </form>
            </div>

            <!-- Success -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Table -->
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
                        @forelse($cashiers as $cashier)
                            <tr class="border-t hover:bg-gray-50">

                                <td class="px-4 py-3 font-medium">{{ $cashier->name }}</td>

                                <td class="px-4 py-3 text-gray-600">{{ $cashier->email }}</td>

                                <td class="px-4 py-3">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                                        {{ $cashier->status === 'active'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-gray-200 text-gray-600' }}">
                                        {{ ucfirst($cashier->status) }}
                                    </span>
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">

                                        <a href="{{ route('cashiers.edit', $cashier) }}"
                                           class="bg-blue-500 text-white px-3 py-1 rounded-lg text-xs">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('cashiers.toggle-status', $cashier) }}">
                                            @csrf
                                            @method('PATCH')

                                            <button class="px-3 py-1 text-xs rounded-lg
                                                {{ $cashier->status === 'active'
                                                    ? 'bg-yellow-500 text-white'
                                                    : 'bg-green-600 text-white' }}">
                                                {{ $cashier->status === 'active' ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('cashiers.destroy', $cashier) }}"
                                              onsubmit="return confirm('Delete this cashier?')">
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
                                    No cashier accounts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>