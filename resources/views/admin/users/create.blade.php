@extends('layout.admin-layout')

@section('content')
    <main class="p-6">
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border p-6">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Add User</h2>
                <p class="text-sm text-gray-500">Create a new system user</p>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium mb-1">Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full border rounded-lg px-4 py-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full border rounded-lg px-4 py-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Role *</label>
                    <select name="role" class="w-full border rounded-lg px-4 py-2" required>
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $role)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Password *</label>
                    <input type="password" name="password"
                           class="w-full border rounded-lg px-4 py-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Confirm Password *</label>
                    <input type="password" name="password_confirmation"
                           class="w-full border rounded-lg px-4 py-2" required>
                </div>

                <div class="md:col-span-2 flex gap-3">
                    <button type="submit"
                            class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">
                        Save User
                    </button>

                    <a href="{{ route('admin.users.index') }}"
                       class="border px-6 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </main>
@endsection