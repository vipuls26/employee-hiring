<x-layout title="Add Skills">
    <x-header />

    <div class="bg-slate-50 px-4 py-12 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-4xl">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-5 sm:px-8">
                 
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                        Add your skills
                    </h1>

                </div>

                <form action="{{ route('employee.skillStore') }}" method="POST" class="px-6 py-6 sm:px-8">
                    @csrf

                    @php
                        $selectedSkills = old('skills', $selectedSkillIds ?? []);
                    @endphp

                    <div class="mb-6 rounded-xl border border-slate-200 bg-slate-50 px-4 py-4">
                        <p class="text-sm font-semibold text-slate-900">
                            Selected skills
                        </p>

                        @if (count($selectedSkills) > 0)
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($skills as $skill)
                                    @if (in_array($skill->id, $selectedSkills))
                                        <span
                                            class="inline-flex items-center rounded-full bg-slate-700 px-3 py-1 text-xs font-medium text-white">
                                            {{ $skill->name }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <p class="mt-2 text-sm text-slate-500">
                                No skills selected yet.
                            </p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">
                            Choose skills
                            <span class="text-red-500">*</span>
                        </label>


                        @if ($skills->isNotEmpty())
                            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($skills as $skill)
                                    <label
                                        class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">
                                        <input type="checkbox" name="skills[]" value="{{ $skill->id }}"
                                            @checked(in_array($skill->id, $selectedSkills))
                                            class="mt-1 h-4 w-4 rounded border-slate-300 text-slate-700 focus:ring-slate-700" />

                                        <span class="flex-1">
                                            <span class="block text-sm font-semibold text-slate-900">
                                                {{ $skill->name }}
                                            </span>

                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <div class="mt-4 rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-6">
                                <p class="text-sm text-slate-600">
                                    No skills are available yet. Please add skills in the database first.
                                </p>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mt-3 space-y-1">
                                @foreach ($errors->getMessages() as $field => $messages)
                                    @if (str_starts_with($field, 'skills'))
                                        @foreach ($messages as $message)
                                            <p class="text-sm text-red-600">{{ $message }}</p>
                                        @endforeach
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-end">
                        <a href="{{ route('employee.dashboard') }}"
                            class="inline-flex justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                            Cancel
                        </a>

                        <button type="submit"
                            class="inline-flex justify-center rounded-md bg-slate-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-700">
                            Save skills
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-footer />
</x-layout>
