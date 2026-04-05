<script>
    // Minimal Toastr Configuration - Guaranteed to hide
    toastr.options = {
        "timeOut": 5000,
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right"
    };

    // Messages with manual cleanup
    @if(session('success'))
        toastr.success("{{ session('success') }}", "Success");
    @endif

    @if(session('error'))
        toastr.error("{{ session('error') }}", "Error");
    @endif

    // Force clear all toasts after 5.2 seconds
    setTimeout(function() {
        toastr.clear();
    }, 5200);

    @if(session('errors'))
        toastr.error("{{ session('errors') }}", "Error");
    @endif
</script>