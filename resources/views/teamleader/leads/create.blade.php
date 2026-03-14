@extends('layout.team-leader')

@section('content')
    <main class="p-6">
        <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Add New Lead</h2>

            <form action="{{ route('teamleader.leads.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @csrf

                <input type="text" name="business_name" placeholder="Business Name" class="border rounded-lg px-4 py-2" required>
                <input type="text" name="contact_person" placeholder="Contact Person" class="border rounded-lg px-4 py-2" required>
                <input type="text" name="mobile_number" placeholder="Mobile Number" class="border rounded-lg px-4 py-2" required>
                <input type="text" name="whatsapp_number" placeholder="WhatsApp Number" class="border rounded-lg px-4 py-2">
                <input type="email" name="email" placeholder="Email" class="border rounded-lg px-4 py-2">
                <input type="text" name="city" placeholder="City" class="border rounded-lg px-4 py-2">
                <input type="text" name="service_required" placeholder="Service Required" class="border rounded-lg px-4 py-2">
                <input type="text" name="lead_source" placeholder="Lead Source" class="border rounded-lg px-4 py-2">
                <input type="number" step="0.01" name="budget" placeholder="Budget" class="border rounded-lg px-4 py-2">

                <select name="current_status" class="border rounded-lg px-4 py-2" required>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}">{{ $status }}</option>
                    @endforeach
                </select>

                <input type="date" name="next_follow_up_date" class="border rounded-lg px-4 py-2">

                <select name="assigned_to" class="border rounded-lg px-4 py-2">
                    <option value="">Select Sales User</option>
                    @foreach($salesUsers as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>

                <input type="number" step="0.01" name="deal_value" placeholder="Deal Value" class="border rounded-lg px-4 py-2">
                <input type="number" step="0.01" name="commission" placeholder="Commission" class="border rounded-lg px-4 py-2">

                <textarea name="remarks" rows="4" class="border rounded-lg px-4 py-2 md:col-span-2" placeholder="Remarks"></textarea>

                <div class="md:col-span-2">
                    <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Save Lead</button>
                </div>
            </form>
        </div>
    </main>
@endsection