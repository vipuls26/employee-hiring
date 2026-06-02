<div>
    @if (auth()->user()->role->role === 'employee')
        @include('components.header.employee')
    @elseif(auth()->user()->role->role === 'HR')
        @include('components.header.hr')
    @elseif(auth()->user()->role->role === 'Manager')
        @include('components.header.manager')
    @elseif(auth()->user()->role->role === 'Owner')
        @include('components.header.owner')
    @endif
</div>
