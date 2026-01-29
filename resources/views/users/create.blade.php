@extends('layouts.app')

@section('title', 'Create User')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-semibold mb-4">Create User</h1>
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium">Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="mt-1 block w-full px-3 py-2 border rounded-lg @error('name') border-red-500 @enderror" required>
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full px-3 py-2 border rounded-lg @error('email') border-red-500 @enderror" required>
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium">Password *</label>
                    <input type="password" name="password" class="mt-1 block w-full px-3 py-2 border rounded-lg @error('password') border-red-500 @enderror" required>
                    @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium">Confirm Password *</label>
                    <input type="password" name="password_confirmation" class="mt-1 block w-full px-3 py-2 border rounded-lg" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">Role *</label>
                    <select name="role" class="mt-1 block w-full px-3 py-2 border rounded-lg" required>
                        <option value="member">Member</option>
                        <option value="manager">Manager</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Status *</label>
                    <select name="status" class="mt-1 block w-full px-3 py-2 border rounded-lg" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-300 rounded-lg">Cancel</a>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Create User</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
