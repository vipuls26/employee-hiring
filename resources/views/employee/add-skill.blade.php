<x-layout title="Add Skills">
    <x-header />

    <div class="max-w-3xl mx-auto p-6">

        <h1 class="text-2xl font-bold mb-6">
            Add Skills
        </h1>

        <form action="{{ route('employee.skillStore') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block mb-3 font-semibold">
                    Select Skills
                </label>

                @foreach ($skills as $skill)
                    <div class="mb-2">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="skills[]" value="{{ $skill->id }}"
                                {{ in_array($skill->id, old('skills', $selectedSkills)) ? 'checked' : '' }}>

                            <span>{{ $skill->name }}</span>
                        </label>
                    </div>
                @endforeach

                @error('skills')
                    <p class="mt-2 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror

                @error('skills.*')
                    <p class="mt-2 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="flex gap-3">
                <a href="{{ route('employee.dashboard') }}" class="rounded bg-gray-300 px-4 py-2">
                    Cancel
                </a>

                <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">
                    Save Skills
                </button>
            </div>

        </form>

    </div>

    <x-footer />
</x-layout>
