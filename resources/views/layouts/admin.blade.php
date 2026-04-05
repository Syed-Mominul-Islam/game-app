@include('partials.head')

      @include('partials.message')

        <!-- Begin Page Content -->
        <div class="container-fluid px-4">
           @yield('content')
        </div>
        <!-- /.container-fluid -->
@include('partials.footer')