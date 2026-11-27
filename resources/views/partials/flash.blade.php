{{-- session('success' | 'error' | 'warning') flash messages --}}
@foreach(['success' => 'success', 'error' => 'danger', 'warning' => 'warning'] as $key => $variant)
    @if(session($key))
        <x-ui.alert :variant="$variant" class="mb-4">{{ session($key) }}</x-ui.alert>
    @endif
@endforeach
