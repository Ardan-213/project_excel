<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    @include('includes.style')

</head>

<body id="page-top">

    <div id="wrapper">

        @include('includes.sidebar')

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">

                @include('includes.navbar')`
                @yield('content')

            </div>


            @include('includes.footer')

        </div>

    </div>

    @include('includes.script')

</body>

</html>
