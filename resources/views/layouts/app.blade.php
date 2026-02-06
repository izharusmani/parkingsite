<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $adminSetting = \App\AdminSetting::first();
    @endphp
    <link rel="shortcut icon" href="{{  url('upload/'.$adminSetting->favicon)  }}">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta name="base_url" content="{{ url('/') }}" />

    <title>{{ $adminSetting->name }}  {{$title ?? ''}}</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link href="{{ asset('argon') }}/vendor/nucleo/css/nucleo.css" rel="stylesheet">
    <link href="{{ asset('argon') }}/vendor/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link type="text/css" href="{{ asset('argon') }}/css/argon.css?v=1.0.0" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote-bs4.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="{{ asset('argon') }}/css/dataTables.min.css" rel="stylesheet" />
    <link href="{{ asset('argon') }}/css/custom-admin.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        :root{
            --primary_color : <?php echo $adminSetting->color ?>;
            --primary_color_hover : <?php echo $adminSetting->color.'cc' ?>;
        }
    </style>
    @if (session('direction') == 'rtl')
        <link href="{{ asset('argon') }}/css/rtl_direction.css" rel="stylesheet">
    @endif
</head>

<body>
    @auth()
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
        @include('layouts.navbars.sidebar')
    @endauth


    <div class="main-content rlt_maincontent">
        @include('layouts.navbars.navbar')
        @if (auth()->check())
        @yield('content')
        @if (App\AdminSetting::first()->license_status)
            @yield('license')
        @else
            <script>
                //var a = $('meta[name=base_url]').attr('content');
                //if(window.location.origin + window.location.pathname != a + '/licenseactive')
                // if(window.location.pathname != '/licenseactive')
                //{
                  //  window.alert('License is deactivates please active your license.');
                    //window.location.href=(a+'/licenseactive');
               // }
            </script>
            @yield('license')
        @endif
    @else
        @yield('content')
    @endif
    </div>
    <!-- <script src="{{ asset('argon') }}/vendor/jquery/dist/jquery.min.js"></script> -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- <script src="{{ asset('argon') }}/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script> -->

    @stack('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('argon') }}/js/argon.js?v=1.0.0"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote-bs4.js"></script>
    <script src="{{ asset('argon') }}/js/own.js"></script>
    <script src="{{ asset('argon') }}/js/datatables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
    <script>
        // document.querySelectorAll('textarea').forEach(textarea => {
        //     ClassicEditor
        //     .create(textarea)
        //     .catch(error => {
        //         console.error(error);
        //     });
        // });
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Select all inputs with the 'numberInput' class
        const numberInputs = document.querySelectorAll('.numberInput');
        
        // Loop through each number input field
        numberInputs.forEach(function(input) {
            // Add the event listener for the 'input' event
            input.addEventListener('input', function() {
                let value = this.value;
                
                // Replace anything that is not a digit or a decimal point
                // This will also block 'e' and other invalid characters
                value = value.replace(/[^0-9.]/g, '');
                
                // Allow only one decimal point
                if ((value.match(/\./g) || []).length > 1) {
                    value = value.replace(/\.+$/, ''); // Remove extra decimal points
                }
                
                // Update the input value with the cleaned value
                this.value = value;
            });
        });
    });
    </script>
<script>
    flatpickr("#from_time", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true
    });
    flatpickr("#to_time", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true
    });
    flatpickr("#offense_date", {
        enableTime: false,
        dateFormat: "Y-m-d",      // Match the input value (Laravel format)
        altInput: true,
        altFormat: "d/m/Y",       // Show in DD/MM/YYYY to the user
    });
    flatpickr("#daily_closure_date", {
        enableTime: false,
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d/m/Y",
    });
    flatpickr("#transaction_date", {
        enableTime: false,
        dateFormat: "Y-m-d", 
        altInput: true,
        altFormat: "d/m/Y", 
    });
    
</script>
<script>
    $('#parking_space').on('change', function() {
        let spaceId = $(this).val();
        $('#zone_id').html('<option value="">-- Loading Zones --</option>');
        if (spaceId) {
            $.get('/zones-by-parking-space/' + spaceId, function(data) {
                let options = '<option value="">-- Select Zone --</option>';
                data.forEach(function(zone) {
                    options += `<option value="${zone.id}">${zone.name}</option>`;
                });
                $('#zone_id').html(options);
            });
        } else {
            $('#zone_id').html('<option value="">-- Select Zone --</option>');
        }
    });
</script>
<script>
    document.getElementById('add-plan-row').addEventListener('click', function() {
        var original = document.querySelector('.plan-item');
        var newRow = original.cloneNode(true);

        // Clear values in cloned row
        newRow.querySelectorAll('input').forEach(input => input.value = '');
        newRow.querySelectorAll('select').forEach(select => select.selectedIndex = 0);

        // Show the delete button in the cloned row
        let deleteBtn = newRow.querySelector('.remove-plan-row');
        deleteBtn.classList.remove('d-none');

        document.getElementById('plan-fields').appendChild(newRow);
    });

    document.getElementById('plan-fields').addEventListener('click', function(e) {
        if (e.target && e.target.closest('.remove-plan-row')) {
            e.target.closest('.plan-item').remove();
        }
    });
</script>
<script>
    $(document).ready(function () {

        // Handle change event
        $('#space_id').on('change', function (e, triggeredManually) {
            // Skip AJAX if this was triggered programmatically
            if (triggeredManually) {
                return;
            }

            var spaceId = $(this).val();
            if (spaceId) {
                $.ajax({
                    url: '/zones/' + spaceId,
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#zone_id').empty();
                        $('#zone_id').append('<option value="">-- Select Zone --</option>');
                        $.each(data, function (key, zone) {
                            $('#zone_id').append('<option value="' + zone.id + '">' + zone.name + '</option>');
                        });
                    }
                });
            } else {
                $('#zone_id').empty().append('<option value="">-- Select Zone --</option>');
            }
        });

        // Trigger change manually on page load and prevent AJAX
        @if(isset($slot))
            $('#space_id').trigger('change', [true]); // pass custom param to skip AJAX
        @endif
    });
</script>
</body>

</html>
