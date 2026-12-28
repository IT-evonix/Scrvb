<a class="btn-scrvb{{ isset($variant) && $variant !== 'red' ? ' btn-scrvb--'.$variant : '' }}{{ isset($class) ? ' '.$class : '' }}" href="{{ $href }}">
    <span>{{ $label }}</span>
    @include('partials.arrow-icon')
</a>
