<x-app-layout>
    <div class="min-h-screen bg-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Activity Logs</h1>
                    <p class="text-sm text-gray-500 mt-1">Track user activity across modules in the system</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow p-6">
                <div class="mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
                        <h2 class="text-xl font-semibold text-gray-800">Filter Activity Logs</h2>

                        <a
                            href="{{ route('activity-logs.export.csv', request()->query()) }}"
                            class="inline-flex items-center justify-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl transition"
                        >
                            Export CSV
                        </a>
                    </div>

                    <form method="GET" action="{{ route('activity-logs.index') }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Search logs..."
                                class="w-full border border-gray-300 rounded-xl px-4 py-2"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">User</label>
                            <select name="user_id" class="w-full border border-gray-300 rounded-xl px-4 py-2">
                                <option value="">All Users</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ (string) $userId === (string) $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Module</label>
                            <select name="module" class="w-full border border-gray-300 rounded-xl px-4 py-2">
                                <option value="">All Modules</option>
                                @foreach($modules as $moduleOption)
                                    <option value="{{ $moduleOption }}" {{ $module === $moduleOption ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $moduleOption)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Action</label>
                            <select name="action" class="w-full border border-gray-300 rounded-xl px-4 py-2">
                                <option value="">All Actions</option>
                                @foreach($actions as $actionOption)
                                    <option value="{{ $actionOption }}" {{ $action === $actionOption ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $actionOption)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date From</label>
                            <input
                                type="date"
                                name="date_from"
                                value="{{ $dateFrom }}"
                                class="w-full border border-gray-300 rounded-xl px-4 py-2"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date To</label>
                            <input
                                type="date"
                                name="date_to"
                                value="{{ $dateTo }}"
                                class="w-full border border-gray-300 rounded-xl px-4 py-2"
                            >
                        </div>

                        <div class="md:col-span-2 xl:col-span-3 flex flex-wrap gap-2 pt-2">
                            <button
                                type="submit"
                                class="bg-gray-800 hover:bg-black text-white px-4 py-2 rounded-xl transition"
                            >
                                Apply Filters
                            </button>

                            <a
                                href="{{ route('activity-logs.index') }}"
                                class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-xl transition"
                            >
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
                    <h2 class="text-xl font-semibold text-gray-800">Activity History</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-left">
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Date</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">User</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Module</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Action</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Description</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr class="hover:bg-gray-50 align-top">
                                    <td class="px-4 py-3 border-b text-sm text-gray-700 whitespace-nowrap">
                                        {{ $log->created_at->format('M d, Y h:i A') }}
                                    </td>

                                    <td class="px-4 py-3 border-b text-sm text-gray-800 font-medium whitespace-nowrap">
                                        {{ $log->user->name ?? 'System / Unknown' }}
                                    </td>

                                    <td class="px-4 py-3 border-b text-sm text-gray-700 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                            {{ ucfirst(str_replace('_', ' ', $log->module)) }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 border-b text-sm text-gray-700 whitespace-nowrap">
                                        @php
                                            $actionClass = match(strtolower($log->action)) {
                                                'create', 'login', 'stockin', 'stock_in' => 'bg-green-100 text-green-700',
                                                'update', 'edit', 'checkout', 'toggle_status' => 'bg-yellow-100 text-yellow-700',
                                                'delete', 'logout' => 'bg-red-100 text-red-700',
                                                default => 'bg-gray-100 text-gray-700',
                                            };
                                        @endphp

                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $actionClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 border-b text-sm text-gray-700 min-w-[280px]">
                                        {{ $log->description }}
                                    </td>

                                    <td class="px-4 py-3 border-b text-sm text-gray-700 whitespace-nowrap">
                                        {{ $log->ip_address ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                        No activity logs found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>