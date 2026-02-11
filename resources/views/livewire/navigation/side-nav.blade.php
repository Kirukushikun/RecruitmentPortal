<div>
    <ul class="nav">
        @foreach($route_title as $title => $value)
            <li class="nav-item {{ Route::is($value['route']) ? 'active' : '' }}">
                <a class="nav-link" href="{{ route($value['route']) }}">
                    <i class="{{ $value['icon'] }}"></i>
                    <p>{{ $value['title'] }}</p>
                </a>
            </li>
        @endforeach
    </ul>
</div>
