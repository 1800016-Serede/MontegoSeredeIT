<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="app-url" content="{{ url('/') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ config('app.name') }} | Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap">

    <link rel="stylesheet" href="{{ asset('assets/css/vendors.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/aiz-core.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-style.css') }}">

    <style>
        :root {
            --primary: #009ef7;
            --hov-primary: #008cdd;
            --soft-primary: #f1fafd;
            --secondary: #a1a5b3;
            --success: #19c553;
            --soft-success: #e6fff3;
            --warning: #ffc700;
            --danger: #F0416C;
            --dark: #232734;
        }
        body {
            font-size: 12px;
            font-family: 'Public Sans', sans-serif;
        }
        .border-gray { border-color: #e4e5eb !important; }
        .card {
            border-radius: 8px;
            background: #fff;
            border: 1px solid #f1f1f4;
            box-shadow: 0px 6px 14px rgba(35, 39, 52, 0.04);
        }
        .form-control { border: 1px solid #e4e5eb; }
        /* Sidebar card reset — remove Bootstrap card margins inside the AIZ sidebar slot */
        .aiz-sidebar .card.user-sidebar {
            margin: 0 !important;
            border-radius: 0 !important;
            border: none !important;
            min-height: 100vh;
            box-shadow: none !important;
        }
        .aiz-sidebar .card.user-sidebar .card-header {
            border-radius: 0 !important;
        }
        .aiz-sidebar .card.user-sidebar .card-body {
            padding: 0 !important;
        }
        :root {
            --navbar-text-color: #fff;
            --navbar-hover-bg: rgba(255,255,255,0.13);
            --navbar-active-bg: rgba(255,255,255,0.3);
            --navbar-after-bg: #cfd4e6;
        }
    </style>

    <script>
        var AIZ = AIZ || {};
        AIZ.local = {
            nothing_selected: 'Nothing selected',
            nothing_found: 'Nothing found',
            choose_file: 'Choose file',
            file_selected: 'File selected',
            files_selected: 'Files selected',
            add_more_files: 'Add more files',
            adding_more_files: 'Adding more files',
            drop_files_here_paste_or: 'Drop files here, paste or',
            browse: 'Browse',
            upload_complete: 'Upload complete',
            upload_paused: 'Upload paused',
            resume_upload: 'Resume upload',
            pause_upload: 'Pause upload',
            retry_upload: 'Retry upload',
            cancel_upload: 'Cancel upload',
            uploading: 'Uploading',
            processing: 'Processing',
            complete: 'Complete',
            file: 'File',
            files: 'Files',
            saving: 'Saving',
            something_went_wrong: 'Something went wrong!',
            error_occured_while_processing: 'An error occurred while processing',
            saving_as_draft: 'Saving As Draft',
        }
    </script>
</head>

<body class="">

    <div class="aiz-main-wrapper">
        <div class="aiz-sidebar-wrap">
            <div class="aiz-sidebar left" style="background-color: #00002E; overflow-y: auto; padding: 0; width: 260px;">
                @include('admin-settings-sidebar')
            </div>
        </div>
        <div class="aiz-content-wrapper bg-white" style="margin-left: 260px;">
            @include('backend.inc.admin_nav')
            <div class="aiz-main-content">
                <div class="px-15px px-lg-25px">
                    @yield('content')
                </div>
                <div class="bg-white text-center py-3 px-15px px-lg-25px mt-auto border-top">
                    <p class="mb-0">&copy; {{ config('app.name') }}</p>
                </div>
            </div>
        </div>
    </div>

    @include('modals.bulk_action_modal')
    @yield('modal')

    <script src="{{ asset('assets/js/vendors.js') }}"></script>
    <script src="{{ asset('assets/js/aiz-core.js') }}"></script>
    <script src="{{ asset('assets/js/aiz-form-submission.js') }}"></script>

    @yield('script')

    <script type="text/javascript">
        @foreach (session('flash_notification', collect())->toArray() as $message)
            AIZ.plugins.notify('{{ $message['level'] }}', '{{ $message['message'] }}');
        @endforeach

        $('.dropdown-menu a[data-toggle="tab"]').click(function(e) {
            e.stopPropagation()
            $(this).tab('show')
        })
    </script>
</body>
</html>
