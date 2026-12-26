<!DOCTYPE html>
<html lang="en">
    <head>
        <title>@yield('title', 'TodoList')</title>
        <meta name="referrer" content="no-referrer">
        <meta name="robots" content="noindex, nofollow">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" nonce="{{ Vite::cspNonce() }}"
            href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.9/css/bootstrap.min.css"
            integrity="sha512-ZuV2yPmu5OcwTgfUHURSM2QYEMPA9UIPpMr/U9gJEdRB+1VcCJaUc/GJrO9WwZVNR3JB7mgzkRtRwor+BcaPAA=="
            crossorigin="anonymous" referrerpolicy="no-referrer">
        <link rel="stylesheet" nonce="{{ Vite::cspNonce() }}"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
            integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer">
        <link rel="stylesheet" href="{{ asset('assets/todo.css') }}" type="text/css">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/favicon/apple-touch-icon.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon/favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon/favicon-16x16.png') }}">
        <link rel="manifest" href="{{ asset('assets/favicon/site.webmanifest') }}">
    </head>
    <body>
        <div class="container">
            @if (!empty($errors ?? []))
                @foreach (is_array($errors) ? $errors : $errors->all() as $error)
                    <div class="alert alert-danger">{{ $error }}</div>
                @endforeach
            @endif
        </div>

        <div class="container">
            @yield('body')
        </div>

        <script nonce="{{ Vite::cspNonce() }}"
            src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.1.0/jquery.min.js"
            integrity="sha512-LAwtVcZXPhBWVFQr9JK27ozsjKIZWJ6Y811gxInOV82L55pvK12upCcTye8dhlVJ5iIllnd4LO0zq9Ue80vxbQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script nonce="{{ Vite::cspNonce() }}"
            src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.9/js/bootstrap.min.js"
            integrity="sha512-e4zOZ7FnTZI7kJRWkYI2JKl3+U1FbaFBGa6dOOO6uzKg78sRp48AqLVMpOPjezjoSn4M8RsrbBAvQclR3x7riA=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script nonce="{{ Vite::cspNonce() }}"
            src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.6.4/chart.umd.min.js"
            integrity="sha512-pnU17Y0qR5fo5oyWmlxHg/7wlUhRfnsjjuDmPzWm4e4xowQ/dj/soMhdcbaJLOWE068+EDY1wpMwtvU0dPZtdQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="{{ asset('assets/todo.js') }}"></script>
    </body>
</html>
