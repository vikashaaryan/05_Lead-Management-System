@extends('layout.admin-layout')


@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border p-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Update Lead Status</h2>
        <p class="text-sm text-gray-500">Lead: {{ $lead->lead_uid }} - {{ $lead->business_name }}</p>
    </div>

    <form action="{{ route('admin.leads.updateStatus', $lead->id) }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Current Status</label>
            <select name="current_status" class="w-full border rounded-lg px-4 py-2" required>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" {{ $lead->current_status == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Next Follow-up Date</label>
            <input type="date" name="next_follow_up_date"
                   value="{{ old('next_follow_up_date', $lead->next_follow_up_date) }}"
                   class="w-full border rounded-lg px-4 py-2">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Remarks / Follow-up Note</label>
            <textarea name="remarks" rows="4" class="w-full border rounded-lg px-4 py-2">{{ old('remarks', $lead->remarks) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">
                Update Status
            </button>

            <a href="{{ route('admin.leads.show', $lead->id) }}"
               class="border px-6 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection