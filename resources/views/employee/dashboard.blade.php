<x-layout title="Employee Dashboard">
    <x-header />

    <div class="mx-auto max-w-7xl px-4 py-8 mb-15">

        @if ($jobs->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pb-10">

                @foreach ($jobs as $job)
                    <form action="{{ route('employee.apply', $job->id) }}" method="POST">
                        @csrf
                        <div
                            class="group bg-white rounded-2xl shadow-sm border-2 border-slate-200 flex flex-col h-full">

                            {{-- job + salary --}}
                            <div class="p-6 flex-grow:1">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900">
                                            <i class="pi pi-briefcase text-gray-400 mr-2"></i>{{ $job->name }}
                                        </h3>
                                        <p class="text-base font-semibold text-gray-600 mt-1">
                                            <i class="pi pi-wallet text-gray-400 mr-2"></i> ₹ {{ $job->salary }}
                                        </p>
                                    </div>
                                    {{-- job type --}}
                                    <span
                                        class="inline-block bg-slate-50 text-slate-700 text-xs font-semibold px-3 py-1 rounded-full border border-slate-200">
                                        {{ $job->type }}
                                    </span>
                                </div>

                                {{-- company detail --}}
                                <div class="space-y-3 bg-slate-50 rounded-xl p-4 mt-4">
                                    <div class="flex items-center text-gray-700">
                                        <i class="pi pi-building text-gray-400 w-5"></i>
                                        <span
                                            class="text-sm font-medium text-gray-900 ml-2">{{ $job->company->name }}</span>
                                    </div>
                                    <div class="flex items-center text-gray-600">
                                        <i class="pi pi-map-marker text-gray-400 w-5"></i>
                                        <span class="text-sm text-gray-600 ml-2">{{ $job->company->location }}</span>
                                    </div>
                                    <div class="flex items-center text-gray-600">
                                        <i class="pi pi-phone text-gray-400 w-5"></i>
                                        <span class="text-sm text-gray-600 ml-2">{{ $job->company->phone }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- apply --}}
                            <div class="p-3 bg-slate-50 border-t border-slate-200 flex items-center justify-end">
                                <button type="submit"
                                    class="w-full sm:w-auto bg-slate-700 hover:bg-slate-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-all duration-200 shadow-sm hover:shadow flex items-center justify-center gap-2">
                                    Apply
                                </button>
                            </div>
                        </div>

                    </form>
                @endforeach
            </div>

            <div class="pb-10">
                {{ $jobs->links() }}
             </div>
        @else
            <div class="flex justify-center">
                <p class="text-2xl text-gray-500 pt-10">
                    {{ request()->hasAny(['search', 'type', 'company']) ? 'No jobs match your current search and filters.' : 'No recent job posts found.' }}
                </p>
            </div>
        @endif

    </div>
    <x-footer />

</x-layout>
