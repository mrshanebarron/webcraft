<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-xl font-semibold text-gray-800">Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Portfolio Projects</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalProjects }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Total Inquiries</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalInquiries }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">New Inquiries</p>
                    <p class="text-3xl font-bold text-electric-600 mt-1">{{ $newInquiries }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display text-lg font-semibold text-gray-900">Recent Inquiries</h3>
                    <a href="{{ route('admin.inquiries.index') }}" class="text-sm text-electric-600 hover:text-electric-800">View all &rarr;</a>
                </div>
                @if($recentInquiries->count())
                <div class="space-y-3">
                    @foreach($recentInquiries as $inq)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-sm text-gray-900">{{ $inq->name }}</p>
                            <p class="text-xs text-gray-500">{{ $inq->email }} &middot; {{ $inq->service?->name ?? 'General' }}</p>
                        </div>
                        <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $inq->status === 'new' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($inq->status) }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-gray-500 py-4">No inquiries yet.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
