<dl class="mf-kpis {{ $class ?? '' }}" aria-label="{{ $label }}">
    @foreach($metrics as [$name, $value, $detail])
        <div class="mf-kpi">
            <dt>{{ $name }}</dt>
            <dd>
                {{ $value }}
                @if($detail)
                    <small>{{ $detail }}</small>
                @endif
            </dd>
        </div>
    @endforeach
</dl>
