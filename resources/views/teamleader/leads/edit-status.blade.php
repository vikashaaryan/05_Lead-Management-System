@extends('layout.team-leader')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border p-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Update Lead Status</h2>
        <p class="text-sm text-gray-500">Lead: {{ $lead->lead_uid }} - {{ $lead->business_name }}</p>
    </div>

    <form action="{{ route('teamleader.leads.updateStatus', $lead->id) }}" method="POST" class="space-y-5">
        @csrf

        <select name="current_status" class="w-full border rounded-lg px-4 py-2" required>
            @foreach($statuses as $status)
                <option value="{{ $status }}" {{ $lead->current_status == $status ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>

        <input type="date" name="next_follow_up_date"
               value="{{ old('next_follow_up_date', $lead->next_follow_up_date) }}"
               class="w-full border rounded-lg px-4 py-2">

        <textarea name="remarks" rows="4" class="w-full border rounded-lg px-4 py-2">{{ old('remarks', $lead->remarks) }}</textarea>

        <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Update</button>
    </form>
</div>
@endsection