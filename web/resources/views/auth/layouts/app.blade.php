<!DOCTYPE html>

<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="../assets/" data-template="vertical-menu-template-free">
<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

@yield('title')

@include('layouts.header')

<style>
    body {
        --dot-bg: #f3f3f3;
        --dot-color: #007bff;
        --dot-size: 2px;
        --dot-space: 50px;
        background:
            linear-gradient(90deg, var(--dot-bg) calc(var(--dot-space) - var(--dot-size)), transparent 1%) center / var(--dot-space) var(--dot-space),
            linear-gradient(var(--dot-bg) calc(var(--dot-space) - var(--dot-size)), transparent 1%) center / var(--dot-space) var(--dot-space),
            var(--dot-color);
    }
</style>

<body>

    {{-- <button type="button" class="btn btn-primary" id="toastbtn">Show Toast</button> --}}

    <div class="toast-container top-0 end-0 p-3 ">
        <div class="toast fade bg-danger" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-body">
                <div class="d-flex gap-4">
                    <span class="text-primary"><i class="fa-solid fa-circle-info fa-lg"></i></span>
                    <div class="d-flex flex-grow-1 align-items-center">
                        <span class="fw-semibold">{{$errors->first()}}</span>
                        <button type="button" class="btn-close btn-close-sm btn-close-black ms-auto"
                            data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Layout wrapper -->
    @yield('content')

    @include('layouts.footer')
   