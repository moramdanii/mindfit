<!DOCTYPE html>
<html lang="en">
<head>
    @include('user.include.head')
</head>
<body>
    <script>
        (function() {
            try {
                var key = 'mf_sidebar_hidden';
                var hidden = localStorage.getItem(key) === '1';
                if (hidden) {
                    document.body.classList.add('sidebar-hidden');
                } else {
                    document.body.classList.remove('sidebar-hidden');
                }
            } catch (e) {
                // no-op
            }
        })();
    </script>
    <div class="page-container">
        @include('user.include.header')
        @include('user.include.sidebar')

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

    @include('user.include.scripts')

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Persist sidebar state (open/close) across refresh
            const sidebarStorageKey = 'mf_sidebar_hidden';

            function persistSidebarState() {
                try {
                    const isHidden = document.body.classList.contains('sidebar-hidden');
                    localStorage.setItem(sidebarStorageKey, isHidden ? '1' : '0');
                } catch (e) {
                    // no-op
                }
            }

            // After the template toggles the class, store the final state
            $('#sidebar-toggle').on('click.mfPersistSidebar', function() {
                setTimeout(function() {
                    persistSidebarState();
                    window.dispatchEvent(new Event('mf-sidebar-toggled'));
                }, 0);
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
</body>
</html>
