<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->
<script src="{{ asset('/') }}assets/vendor/libs/jquery/jquery.js"></script>
<script src="{{ asset('/') }}assets/vendor/libs/popper/popper.js"></script>
<script src="{{ asset('/') }}assets/vendor/js/bootstrap.js"></script>
<script src="{{ asset('/') }}assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

<script src="{{ asset('/') }}assets/vendor/js/menu.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

<!-- endbuild -->

<!-- Vendors JS -->
<script src="{{ asset('/') }}assets/vendor/libs/apex-charts/apexcharts.js"></script>

<!-- Main JS -->
<script src="{{ asset('/') }}assets/js/main.js"></script>

<!-- Page JS -->
<script src="{{ asset('/') }}assets/js/dashboards-analytics.js"></script>


<script type="text/javascript" src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<script src="https://cdn.datatables.net/1.10.8/js/jquery.dataTables.min.js" defer="defer"></script>
{{-- <script src="{{ asset('/') }}assets/resource/tiny_mce.js"></script> --}}
<script src="{{ asset('/') }}assets/vendor/libs/jquery/jquery.js"></script>
<script src="{{ asset('/') }}assets/vendor/libs/popper/popper.js"></script>
<script src="{{ asset('/') }}assets/vendor/js/bootstrap.js"></script>
<script src="{{ asset('/') }}assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('/') }}assets/vendor/js/menu.js"></script>
<!-- endbuild -->

<!-- Vendors JS -->

<!-- Main JS -->
<script src="{{ asset('/') }}assets/js/main.js"></script>

<!-- Page JS -->
<script src="{{ asset('/') }}assets/js/ui-modals.js"></script>
@yield('script-js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // error toast
        // var toastElList = [].slice.call(document.querySelectorAll('.toast'));
        var toastError = document.querySelector('.toast');
        var toast = new bootstrap.Toast(toastError);

        // Check if there are any errors and show the toast
        @if ($errors->any())
            toast.show();
        @endif

        // success toastS
        var toastSuccess = document.querySelector('.toast-success');
        var toastSuccess = new bootstrap.Toast(toastSuccess);



        // Check if there are any errors and show the toast
        @if (session('success'))
            toastSuccess.show();
        @endif

    });


    $(document).ready(function() {
        var table = $('#example').DataTable({
            createdRow: function(row, data, index) {
                $(row).addClass('selected')
            }
        });

        table.on('click', 'tbody tr', function() {
            var $row = table.row(this).nodes().to$();
            var hasClass = $row.hasClass('selected');
            if (hasClass) {
                $row.removeClass('selected')
            } else {
                $row.addClass('selected')
            }
        })

        table.rows().every(function() {
            this.nodes().to$().removeClass('selected')
        });


        var dropdownToogle = document.getElementById('profile-dropdown');


    });



    document.addEventListener("DOMContentLoaded", function(event) {
        Echo.channel('test')
            .listen('TestEvent', (e) => {
                alert('berhasil ngelisten');
            });
    });
</script>



</body>

</html>
