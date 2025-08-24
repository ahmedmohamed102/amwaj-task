<form id="createUserForm" action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data"
    class="p-4 space-y-4">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="name" class="block font-medium">{{ __('Name') }} <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" placeholder="{{ __('Enter Name') }}" required
                class="field-style w-full">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="email" class="block font-medium">{{ __('Email') }} <span class="text-red-500">*</span></label>
            <input type="email" name="email" id="email" placeholder="{{ __('Enter Email') }}" required
                class="field-style w-full">
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="notes" class="block font-medium">{{ __('Notes') }}</label>
        <textarea name="notes" id="notes"
            class="mt-1 block w-full field-style"></textarea>
    </div>

    <div class="flex justify-end gap-2">
        <button type="button" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-md"
            onclick="closeModal()">{{ __('Cancel') }}</button>
        <button type="submit"
            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md">{{ __('Create') }}</button>
    </div>
</form>
