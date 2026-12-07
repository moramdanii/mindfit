<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin.include.head')
</head>
<body>
    <div class="page-container">
        @include('admin.include.header')
        @include('admin.include.sidebar')

        <div class="page-content">
            <div class="main-wrapper">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    @include('admin.include.scripts')

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Ensure sidebar is visible on page load
            $('body').removeClass('sidebar-hidden');

            // Notify layout changes (used to recalc widgets like DataTables)
            $('#sidebar-toggle').on('click.mfSidebarToggled', function() {
                // Template toggles class immediately; wait for CSS transition
                setTimeout(function() {
                    window.dispatchEvent(new Event('mf-sidebar-toggled'));
                }, 250);
            });

            // Simple logout with SweetAlert2
            $('#logout-link').on('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Keluar dari Akun?',
                    text: "Anda yakin ingin keluar?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Keluar!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#logout-form').submit();
                    }
                });
            });
        });
    </script>

    <script>
        (function() {
            function adjustAllDataTables() {
                if (!window.jQuery) return;
                var $ = window.jQuery;
                if (!$.fn || !$.fn.dataTable || !$.fn.dataTable.tables) return;

                try {
                    var tablesApi = $.fn.dataTable.tables({ visible: true, api: true });
                    if (!tablesApi || !tablesApi.columns) return;
                    tablesApi.columns.adjust();
                    if (tablesApi.responsive && typeof tablesApi.responsive.recalc === 'function') {
                        tablesApi.responsive.recalc();
                    }
                    if (typeof tablesApi.draw === 'function') {
                        tablesApi.draw(false);
                    }
                } catch (e) {
                    // no-op
                }
            }

            function scheduleAdjust() {
                setTimeout(adjustAllDataTables, 300);
            }

            window.addEventListener('mf-sidebar-toggled', scheduleAdjust);
            window.addEventListener('resize', scheduleAdjust);
        })();
    </script>

    @yield('scripts')
</body>
</html>
