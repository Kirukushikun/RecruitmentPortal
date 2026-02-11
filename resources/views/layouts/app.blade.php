<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  {{-- HEAD --}}
  <head>
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

    @include('layouts.head')
  </head>
  {{-- END HEAD --}}
  <body>
    <div class="wrapper">
      {{-- SIDE NAV --}}
      @if(\Auth::check())
        @include('layouts.side')
      @endif
      {{-- END SIDE NAV --}}
      <div class="@if(\Auth::check()) main-panel @endif">
        {{-- NAV BAR --}}
        @if(\Auth::check())
          @include('layouts.topnav')
        @endif
        {{-- END NAV BAR --}}

        {{-- CONTENT --}}
        @yield('content')
        {{-- END CONTENT --}}

        {{-- CONTENT --}}
        @if(\Auth::check())
          @include('layouts.footer')
        @endif
        {{-- END CONTENT --}}
      </div>
    </div>
  </body>
  {{-- SCRIPTS --}}
  {{-- @if(\Auth::check()) --}}
    @include('layouts.scrpt')
  {{-- @endif  --}}
  {{-- END SCRIPTS --}}
</html>

