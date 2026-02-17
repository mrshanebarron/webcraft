<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-xl font-semibold text-gray-800">Inquiries</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Service</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Budget</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Message</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($inquiries as $inq)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-900">{{ $inq->name }}</p>
                                <p class="text-xs text-gray-500">{{ $inq->email }}</p>
                                @if($inq->company)<p class="text-xs text-gray-400">{{ $inq->company }}</p>@endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $inq->service?->name ?? 'General' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $inq->budget_range ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">{{ Str::limit($inq->message, 60) }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $inq->created_at->format('M j, Y') }}</td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.inquiries.update', $inq) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()"
                                            class="text-xs rounded-lg border-gray-200 focus:border-electric-500 focus:ring-electric-500">
                                        @foreach(['new', 'contacted', 'quoted', 'resolved'] as $s)
                                        <option value="{{ $s }}" {{ $inq->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST" onsubmit="return confirm('Delete this inquiry?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-xs">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">No inquiries yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $inquiries->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
