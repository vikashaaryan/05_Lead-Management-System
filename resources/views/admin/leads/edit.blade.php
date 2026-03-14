@extends('layout.admin-layout')

@section('content')
    <main class="p-6">
        <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-sm border p-6">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Edit Lead</h2>
                <p class="text-sm text-gray-500">
                    Lead ID: {{ $lead->lead_uid }}
                </p>
            </div>

            <form action="{{ route('admin.leads.update', $lead->id) }}" method="POST"
                class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium mb-1">Business Name *</label>
                    <input type="text" name="business_name" value="{{ old('business_name', $lead->business_name) }}"
                        class="w-full border rounded-lg px-4 py-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Contact Person *</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person', $lead->contact_person) }}"
                        class="w-full border rounded-lg px-4 py-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Mobile Number *</label>
                    <input type="text" name="mobile_number" value="{{ old('mobile_number', $lead->mobile_number) }}"
                        class="w-full border rounded-lg px-4 py-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">WhatsApp Number</label>
                    <input type="text" name="whatsapp_number"
                        value="{{ old('whatsapp_number', $lead->whatsapp_number) }}"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $lead->email) }}"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">City</label>
                    <input type="text" name="city" value="{{ old('city', $lead->city) }}"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Service Required</label>
                    <input type="text" name="service_required"
                        value="{{ old('service_required', $lead->service_required) }}"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Lead Source</label>
                    <input type="text" name="lead_source" value="{{ old('lead_source', $lead->lead_source) }}"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Budget</label>
                    <input type="number" step="0.01" name="budget" value="{{ old('budget', $lead->budget) }}"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Current Status *</label>
                    <select name="current_status" class="w-full border rounded-lg px-4 py-2" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}"
                                {{ old('current_status', $lead->current_status) == $status ? 'selected' : '' }}>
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
                    <label class="block text-sm font-medium mb-1">Assign To</label>
                    <select name="assigned_to" class="w-full border rounded-lg px-4 py-2">
                        <option value="">Select User</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}"
                                {{ old('assigned_to', $lead->assigned_to) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ ucfirst(str_replace('_', ' ', $user->role)) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Deal Value</label>
                    <input type="number" step="0.01" name="deal_value"
                        value="{{ old('deal_value', $lead->deal_value) }}"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Commission</label>
                    <input type="number" step="0.01" name="commission"
                        value="{{ old('commission', $lead->commission) }}"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Remarks</label>
                    <textarea name="remarks" rows="4" class="w-full border rounded-lg px-4 py-2">{{ old('remarks', $lead->remarks) }}</textarea>
                </div>

                <div class="md:col-span-2 flex gap-3">
                    <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">
                        Update Lead
                    </button>

                    <a href="{{ route('admin.leads.show', $lead->id) }}"
                        class="border px-6 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </main>
@endsection