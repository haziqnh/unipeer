@props(['messages'])

@if ($messages)
    <div {{ $attributes->merge(['class' => 'error-text']) }}>
        <span class="material-icons">error_outline</span>
        <div>
            @foreach ((array) $messages as $message)
                <p class="mb-0">{{ $message }}</p>
            @endforeach
        </div>
    </div>
@endif