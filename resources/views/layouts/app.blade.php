<!DOCTYPE html>
<html lang="en">

<head>
    <title>Himrishtey Admin</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="{{ asset('assets/files/assets/images/favicon.ico') }}" type="image/x-icon">

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Quicksand:500,700" rel="stylesheet">

    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/files/bower_components/bootstrap/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/files/assets/pages/waves/css/waves.min.css') }}" type="text/css"
        media="all">

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/files/assets/icon/feather/css/feather.css') }}">

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/files/assets/css/font-awesome-n.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/files/bower_components/chartist/css/chartist.css') }}" type="text/css"
        media="all">
    @if(isset($styles))
    @foreach($styles as $style)
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/'.$style) }}">
    @endforeach
    @endif
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/files/assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/files/assets/css/widget.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="{{ asset('assets/files/bower_components/select2/css/select2.min.css') }}" />
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/files/bower_components/bootstrap-multiselect/css/bootstrap-multiselect.css') }}" />
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/files/bower_components/multiselect/css/multi-select.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/files/assets/drag/style.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets//files/bower_components/bootstrap-tagsinput/css/bootstrap-tagsinput.css') }}">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" src="{{ asset('assets/files/bower_components/jquery/js/jquery.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .blurred {
            filter: blur(5px);
            pointer-events: none;
        }
    </style>
    <style>
    .modal-backdrop.show {
        opacity: var(--bs-backdrop-opacity);
        display: none;
    }
    </style>
</head>

<body>
    <div id="memberModal"></div>
    <div class="loader-bg">
        <div class="loader-bar"></div>
    </div>

    <div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">
            @include('admin.partials.header')
            <div class="pcoded-main-container">
                <div class="pcoded-wrapper">
                    @if(auth()->user()->user_type == 1)
                        @include('admin.partials.sidebar')
                    @else
                        @include('admin.partials.sidebar2')
                    @endif

                    @yield('content')

                    <div id="styleSelector">
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div id="loader" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);">
    <img src="{{ asset('assets/loader.gif') }}" alt="Loading..." />
</div>

    <div class="modal fade" id="idproofmodal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="member-title"></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <img class="img-fluid" src="" id="idproofimage">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="remark_member" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Remark</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="member_remark" method="post" action="{{ route('save-remark') }}" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="my_member_id" id="my_member_id">
                    <div class="mb-3 mt-3">
                        <label for="remark1" class="form-label">Remark</label>
                        <input type="text" class="form-control" id="remark1" placeholder="Enter Remark" name="remark" required>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke br">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $("#member_remark").submit(function(e) {
            e.preventDefault(); // Prevent default form submission

            let form = $(this);
            let actionUrl = form.attr('action');

            $.ajax({
                type: "POST",
                url: actionUrl,
                data: form.serialize(),
                success: function(response) {

                    // Reset the form
                    form[0].reset();

                    // Close the Bootstrap 5 modal properly
                    let modal = bootstrap.Modal.getInstance(document.getElementById('remark_member'));
                    if (modal) {
                        modal.hide();
                    }
                },
                error: function(error) {
                    alert("Error saving remark. Please try again.");
                }
            });
        });
    });
</script>


    @include('admin.partials.footer')



    <script type="text/javascript" src="{{ asset('assets/files/bower_components/jquery-ui/js/jquery-ui.min.js') }}">
    </script>
    <script type="text/javascript" src="{{ asset('assets/files/bower_components/popper.js/js/popper.min.js') }}">
    </script>
    <script type="text/javascript" src="{{ asset('assets/files/bower_components/bootstrap/js/bootstrap.min.js') }}">
    </script>

    <script src="{{ asset('assets/files/assets/pages/waves/js/waves.min.js') }}"></script>

    <script type="text/javascript"
        src="{{ asset('assets/files/bower_components/jquery-slimscroll/js/jquery.slimscroll.js') }}"></script>

    <script src="{{ asset('assets/files/assets/pages/chart/float/jquery.flot.js') }}"></script>
    <script src="{{ asset('assets/files/assets/pages/chart/float/jquery.flot.categories.js') }}"></script>
    <script src="{{ asset('assets/files/assets/pages/chart/float/curvedLines.js') }}"></script>
    <script src="{{ asset('assets/files/assets/pages/chart/float/jquery.flot.tooltip.min.js') }}"></script>

    <script src="{{ asset('assets/files/assets/pages/widget/amchart/amcharts.js') }}"></script>
    <script src="{{ asset('assets/files/assets/pages/widget/amchart/gauge.js') }}"></script>
    <script src="{{ asset('assets/files/assets/pages/widget/amchart/serial.js') }}"></script>
    <script src="{{ asset('assets/files/assets/pages/widget/amchart/light.js') }}"></script>
    <script src="{{ asset('assets/files/assets/pages/widget/amchart/pie.min.js') }}"></script>
    <script src="{{ asset('assets/files/assets/pages/widget/amchart/ammap.min.js') }}"></script>
    <script src="{{ asset('assets/files/assets/pages/widget/amchart/usaLow.js') }}"></script>
    @if(isset($scripts))
    @foreach($scripts as $scripts)
    <script src="{{ asset('assets/'.$scripts) }}"></script>
    @endforeach
    @endif
    <script src="{{ asset('assets/files/bower_components/chartist/js/chartist.js') }}"></script>

    <script src="{{ asset('assets/files/assets/js/pcoded.min.js') }}"></script>
    <script src="{{ asset('assets/files/assets/js/vertical/vertical-layout.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/files/assets/pages/dashboard/analytic-dashboard.min.js') }}">
    </script>
    <script type="text/javascript" src="{{ asset('assets/files/assets/js/script.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script type="text/javascript" src="{{ asset('assets/files/bower_components/select2/js/select2.full.min.js') }}">
    </script>

    <script type="text/javascript"
        src="{{ asset('assets/files/bower_components/bootstrap-multiselect/js/bootstrap-multiselect.js') }}">
    </script>
    <script type="text/javascript"
        src="{{ asset('assets/files/bower_components/multiselect/js/jquery.multi-select.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/files/assets/pages/advance-elements/select2-custom.js') }}">
    </script>
    <script type="text/javascript" src="{{ asset('assets/myjs.js') }}"></script>
    <script>
    //setTimeout(function() {
      //  document.getElementById("message").style.display = "none";
    //}, 3000);
    
    </script>
</body>

</html>