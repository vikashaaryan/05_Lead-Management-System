@extends('layout.admin-layout')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border p-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Add Follow-up Note</h2>
        <p class="text-sm text-gray-500">
            Lead: {{ $lead->lead_uid }} - {{ $lead->business_name }}
        </p>
    </div>

    <form action="{{ route('admin.leads.storeNote', $lead->id) }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Follow-up Note</label>
            <textarea name="note" rows="5" class="w-full border rounded-lg px-4 py-2" required>{{ old('note') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Next Follow-up Date</label>
            <input type="date" name="next_follow_up_date" value="{{ old('next_follow_up_date') }}" class="w-full border rounded-lg px-4 py-2">
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">
                Save Note
            </button>

            <a href="{{ route('admin.leads.show', $lead->id) }}" class="border px-6 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection