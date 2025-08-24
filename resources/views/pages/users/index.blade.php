@extends('layouts.app')
@section('title', 'Users')
@section('page-title', 'Users')

@section('page-action')
    <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg" onclick="openModal()">
        <i class="fa-solid fa-plus m-0"></i>
    </button>
@endsection


@section('content')
    <!-- Modal -->
    <div id="createUserModal" class="fixed inset-0 flex items-center justify-center hidden z-50 bg-body">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-lg">
            <div class="flex justify-between items-center p-4">
                <h3 class="text-lg font-semibold">{{ __('Create User') }}</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                @include('pages.users.create')
            </div>
        </div>
    </div>

    <div class="filter-box">
        <form class="filter-form">

            <div class="form-group">
                <label>Name</label>
                <input type="text" placeholder="Enter Name" class="border border-gray-300 rounded-md p-2 field-style">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select class="border border-gray-300 rounded-md p-2 field-style">
                    <option>Select Status</option>
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-search">Apply</button>
                <button type="reset" class="btn btn-reset">Reset</button>
            </div>

        </form>
    </div>

    <table class="w-full border border-gray-200 shadow-md rounded-lg overflow-x-scroll">
        <thead class="bg-gray-100 text-gray-700 text-sm uppercase">
            <tr>
                <th class="border border-gray-200 px-4 py-2 text-left">#</th>
                <th class="border border-gray-200 px-4 py-2 text-left">Name</th>
                <th class="border border-gray-200 px-4 py-2 text-left">Email</th>
                <th class="border border-gray-200 px-4 py-2 text-left">Status</th>
                <th class="border border-gray-200 px-4 py-2 text-center">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($users as $index => $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-2">{{ $index + 1 }}</td>
                    <td class="px-4 py-2 font-medium text-gray-800">{{ $user['name'] }}</td>
                    <td class="px-4 py-2 text-gray-600">{{ $user['email'] }}</td>
                    <td class="px-4 py-2 text-left">
                        @if($user['active'])
                            <span class="bg-green-100 text-green-700 text-xs font-semibold px-2 py-1 rounded-full">Active</span>
                        @else
                            <span class="bg-red-100 text-red-700 text-xs font-semibold px-2 py-1 rounded-full">Inactive</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 flex items-center justify-center gap-2">
                        <a href="#" class="bg-blue-500 hover:bg-blue-600 text-white rounded-lg">
                            <i class="fa-solid fa-pen fa-icon"></i>
                        </a>
                        @can('delete-user')
                            <a href="#" class="bg-red-500 hover:bg-red-600 text-white rounded-lg">
                                <i class="fa-solid fa-trash fa-icon"></i>
                            </a>
                        @endcan
                    </td>
                </tr>
            @endforeach

            @if(count($users) === 0)
                <tr>
                    <td colspan="5" class="text-center text-gray-500 p-4">
                        No users found.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

@endsection

<script>
    function openModal() {
        document.getElementById('createUserModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('createUserModal').classList.add('hidden');
    }
</script>
