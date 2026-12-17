<!doctype html>
<html lang="en">
<head>
    @include('admin.layouts.head')
    @stack('styles')
</head>
<body>
    <div id="main-wrapper">
        @include('admin.layouts.header')
        @include('admin.layouts.sidebar')

        <div class="content-body">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </div>

    @include('admin.layouts.script')
    @stack('scripts')
</body>
</html>