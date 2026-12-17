<!doctype html>
<html class="no-js" lang="en">
    @include('landing.layouts.head')
    <body class="body-bg">

        @include('landing.layouts.header')

        <!-- main-area -->
        <main>
            @yield('content')
        </main>
        <!-- main-area-end -->

        @include('landing.layouts.footer')

        <!-- JS here -->
        @include('landing.layouts.script')
    </body>
</html>