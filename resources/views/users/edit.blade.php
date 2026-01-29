@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-semibold mb-4">Edit User</h1>
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium">Name *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="mt-1 block w-full px-3 py-2 border rounded-lg" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="mt-1 block w-full px-3 py-2 border rounded-lg" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">Password (leave blank to keep current)</label>
                    <input type="password" name="password" class="mt-1 block w-full px-3 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium">Role *</label>
                    <select name="role" class="mt-1 block w-full px-3 py-2 border rounded-lg" required>
                        <option value="member" {{ ($user->role ?? 'member') == 'member' ? 'selected' : '' }}>Member</option>
                        <option value="manager" {{ ($user->role ?? 'member') == 'manager' ? 'selected' : '' }}>Manager</option>
                        <option value="admin" {{ ($user->role ?? 'member') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Status *</label>
                    <select name="status" class="mt-1 block w-full px-3 py-2 border rounded-lg" required>
                        <option value="active" {{ ($user->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ ($user->status ?? 'active') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-300 rounded-lg">Cancel</a>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Update User</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
