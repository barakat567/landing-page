@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Contact Submissions</h1>
            <span class="bg-blue-100 text-blue-800 text-sm font-medium px-2.5 py-0.5 rounded">
                {{ $submissions->count() }} Total
            </span>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($submissions as $submission)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $submission->name }}
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                            <a href="mailto:{{ $submission->email }}" class="text-blue-600 hover:text-blue-800">
                                {{ $submission->email }}
                            </a>
                        </td>
                        <td class="px-4 py-4 text-sm text-gray-500 max-w-xs truncate" title="{{ $submission->message }}">
                            {{ Str::limit($submission->message, 50) }}
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.contact-submissions.update-status', $submission) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <select name="is_read" onchange="this.form.submit()" class="text-xs px-2 py-1 rounded-full font-medium
                                    @if(!$submission->is_read) bg-red-100 text-red-800
                                    @else bg-green-100 text-green-800 @endif">
                                    <option value="0" {{ !$submission->is_read ? 'selected' : '' }}>Unread</option>
                                    <option value="1" {{ $submission->is_read ? 'selected' : '' }}>Read</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $submission->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                            <button onclick="showMessage('{{ addslashes($submission->message) }}', '{{ $submission->name }}')"
                                    class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                            <form method="POST" action="{{ route('admin.contact-submissions.destroy', $submission) }}" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this submission?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            No contact submissions yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($submissions->hasPages())
            <div class="mt-4">
                {{ $submissions->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Message Modal -->
<div id="messageModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4" id="modalTitle"></h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500 whitespace-pre-line" id="modalMessage"></p>
            </div>
            <div class="flex justify-end pt-2">
                <button onclick="closeModal()" class="px-4 py-2 bg-blue-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function showMessage(message, name) {
    document.getElementById('modalTitle').textContent = 'Message from ' + name;
    document.getElementById('modalMessage').textContent = message;
    document.getElementById('messageModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('messageModal').classList.add('hidden');
}
</script>
@endsection
