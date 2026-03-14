@extends('layout.admin-layout')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border p-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Assign Lead</h2>
        <p class="text-sm text-gray-500">
            Lead: {{ $lead->lead_uid }} - {{ $lead->business_name }}
        </p>
    </div>

    <form action="{{ route('admin.leads.assignLead', $lead->id) }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Current Assigned User</label>
            <input type="text"
                   value="{{ $lead->assignee->name ?? 'Not Assigned' }}"
                   class="w-full border rounded-lg px-4 py-2 bg-gray-100"
                   readonly>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Assign To</label>
            <select name="assigned_to" class="w-full border rounded-lg px-4 py-2" required>
                <option value="">Select User</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $lead->assigned_to == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ ucfirst(str_replace('_', ' ', $user->role)) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">
                Save Assignment
            </button>

            <a href="{{ route('admin.leads.show', $lead->id) }}"
               class="border px-6 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection