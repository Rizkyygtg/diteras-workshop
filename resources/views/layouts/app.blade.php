<!DOCTYPE html>

<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="../assets/" data-template="vertical-menu-template-free">

@include('layouts.header')

<style>
    .modal-backdrop.show {
        opacity: 0.3;
    }

    .loadingspinner {
        pointer-events: none;
        width: 2.5em;
        height: 2.5em;
        border: 0.4em solid transparent;
        border-color: #eee;
        border-top-color: #383838;
        border-radius: 50%;
        outline: none;
        animation: loadingspin 1s linear infinite;
    }

    @keyframes loadingspin {
        100% {
            transform: rotate(360deg)
        }
    }

    .body-loading {
        border: none;
        overflow: hidden;

        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
    }
</style>


<body onload="@yield('onstart')" style="background: rgb(243, 243, 243)">
    <!-- Layout wrapper -->
    <div id="loading"
        class="position-fixed w-100 h-100 top-0 start-0 d-flex flex-column justify-content-center align-items-center bg-light"
        style="z-index: 99999;">
        <div class="loadingspinner"></div>
    </div>

    <div class="toast-container top-0 end-0 p-3 ">
        <div class="toast fade bg-danger" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-body">
                <div class="d-flex gap-4">
                    <span class="text-primary"><i class="fa-solid fa-circle-info fa-lg"></i></span>
                    <div class="d-flex flex-grow-1 align-items-center">
                        <span class="fw-semibold">{{ $errors->first() }}</span>
                        <button type="button" class="btn-close btn-close-sm btn-close-black ms-auto"
                            data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="toast-container show top-0 end-0 p-3 ">
        <div class="toast toast-success fade bg-primary" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-body">
                <div class="d-flex gap-4">
                    <span class="text-primary"><i class="fa-solid fa-circle-info fa-lg"></i></span>
                    <div class="d-flex flex-grow-1 align-items-center">
                        @if (session('success'))
                            <span class="fw-semibold">{{ session('success') }}</span>
                        @endif
                        <button type="button" class="btn-close btn-close-sm btn-close-black ms-auto"
                            data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            @include('layouts.sidebar')
            @include('layouts.navbar')
        </div>
    </div>

    @vite('resources/js/app.js')

    @include('layouts.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const loading = document.getElementById('loading');
            loading.style.cssText = "display: none !important";

        });
    </script>

</body>
