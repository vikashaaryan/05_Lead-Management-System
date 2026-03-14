@extends('layout.team-leader')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border p-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Assign Lead</h2>

    <form action="{{ route('teamleader.leads.assignLead', $lead->id) }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Current Assignee</label>
            <input type="text" value="{{ $lead->assignee->name ?? 'Not Assigned' }}"
                class="w-full border rounded-lg px-4 py-2 bg-gray-100" readonly>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Assign To</label>
            <select name="assigned_to" class="w-full border rounded-lg px-4 py-2" required>
                <option value="">Select Sales User</option>
                @foreach($salesUsers as $user)
                    <option value="{{ $user->id }}" {{ $lead->assigned_to == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">Save Assignment</button>
    </form>
</div>
@endsection