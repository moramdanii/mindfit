@extends('user.layout.default')

@section('title', 'Kalender Periode')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #ff5d5d, #ff0000); border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h4 class="mb-0 text-white"><i data-feather="calendar"></i> Kalender Periode</h4>
                    <a href="{{ route('user.period.create') }}" class="btn btn-light btn-sm mt-2 mt-md-0">
                        <i data-feather="plus"></i> Tambah Periode
                    </a>
                </div>
            </div>
        </div>

        <!-- Legend Card -->
        <div class="card mb-3" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-body">
                <h6 class="mb-3">Keterangan:</h6>
                <div class="row">
                    <div class="col-md-4 col-6 mb-2">
                        <div class="d-flex align-items-center">
                            <div style="width: 20px; height: 20px; background-color: #e91e63; border-radius: 4px; margin-right: 8px;"></div>
                            <small>Periode Selesai</small>
                        </div>
                    </div>
                    <div class="col-md-4 col-6 mb-2">
                        <div class="d-flex align-items-center">
                            <div style="width: 20px; height: 20px; background-color: #f06292; border-radius: 4px; margin-right: 8px;"></div>
                            <small>Periode Berlangsung</small>
                        </div>
                    </div>
                    <div class="col-md-4 col-6 mb-2">
                        <div class="d-flex align-items-center">
                            <div style="width: 20px; height: 20px; background-color: #6fa8ff; border-radius: 4px; margin-right: 8px;"></div>
                            <small>Prediksi Periode</small>
                        </div>
                    </div>
                    <div class="col-md-4 col-6 mb-2">
                        <div class="d-flex align-items-center">
                            <div style="width: 20px; height: 20px; background-color: #66bb6a; border-radius: 4px; margin-right: 8px;"></div>
                            <small>Masa Subur</small>
                        </div>
                    </div>
                    <div class="col-md-4 col-6 mb-2">
                        <div class="d-flex align-items-center">
                            <div style="width: 20px; height: 20px; background-color: #388e3c; border-radius: 4px; margin-right: 8px;"></div>
                            <small>Ovulasi</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar Card -->
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-body p-4">
                <div id='calendar'></div>
            </div>
        </div>
    </div>
</div>

<style>
#calendar {
    max-width: 100%;
    margin: 0 auto;
    font-size: 14px;
}

.fc {
    border-radius: 10px;
    font-family: inherit;
}

/* Stronger grid lines & text contrast */
.fc-theme-standard td,
.fc-theme-standard th {
    border-color: #e5e7eb;
}

.fc-theme-standard .fc-scrollgrid {
    border: 1px solid #d1d5db;
    border-radius: 10px;
    overflow: hidden;
}

.fc .fc-col-header-cell-cushion {
    color: #374151;
}

.fc .fc-daygrid-day-frame {
    border-radius: 8px;
}

/* Header styling */
.fc .fc-toolbar-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
}

.fc .fc-button {
    padding: 0.5rem 1rem;
    font-weight: 600;
    text-transform: capitalize;
    border-radius: 8px;
}

.fc .fc-button-primary {
    background-color: #ff5d5d;
    border-color: #ff5d5d;
}

.fc .fc-button-primary:hover {
    background-color: #be185d;
    border-color: #be185d;
}

.fc .fc-button-primary:not(:disabled):active,
.fc .fc-button-primary:not(:disabled).fc-button-active {
    background-color: #ff0000;
    border-color: #ff0000;
}

/* Day headers */
.fc .fc-col-header-cell {
    padding: 12px 8px;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    font-weight: 700;
    font-size: 13px;
    color: #495057;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Day cells */
.fc .fc-daygrid-day {
    background: #ffffff;
}

.fc .fc-daygrid-day:hover {
    background: #f8f9fa;
}

.fc .fc-daygrid-day-number {
    padding: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #111827;
}

.fc .fc-day-today {
    background: #eff5ff !important;
}

.fc .fc-day-today .fc-daygrid-day-number {
    background: #6fa8ff;
    color: white;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

/* Event styling */
.fc-event {
    cursor: pointer;
    border: none;
    font-weight: 600;
    font-size: 13px;
    padding: 4px 8px;
    margin-bottom: 2px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.12);
    transition: all 0.2s;
}

.fc-event .fc-event-title,
.fc-event .fc-event-time {
    color: inherit;
}

.fc-event:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

.fc-daygrid-event {
    border-radius: 6px;
    padding: 4px 8px;
    white-space: normal;
    line-height: 1.4;
}

.fc-daygrid-event-dot {
    display: none;
}

.fc .fc-daygrid-event-harness {
    margin-top: 2px;
}

/* More link */
.fc .fc-more-link {
    color: #ec4899;
    font-weight: 600;
    font-size: 12px;
}

.fc .fc-more-link:hover {
    color: #be185d;
}

/* Responsive: tighter calendar UI on phones */
@media (max-width: 576px) {
    .card-body.p-4 {
        padding: 16px !important;
    }

    .fc .fc-toolbar {
        flex-wrap: wrap;
        gap: 8px;
    }

    .fc .fc-toolbar-title {
        font-size: 1.15rem;
        text-align: center;
        width: 100%;
    }

    .fc .fc-button {
        padding: 0.35rem 0.6rem;
        font-size: 0.8rem;
    }

    .fc .fc-col-header-cell {
        padding: 8px 4px;
        font-size: 11px;
    }

    .fc .fc-daygrid-day-number {
        padding: 6px;
        font-size: 12px;
    }

    .fc-event {
        font-size: 11px;
        padding: 2px 6px;
    }

    /* Prevent event titles from wrapping per character on very narrow cells */
    .fc .fc-daygrid-event .fc-event-title {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Hide time text such as "00" on mobile */
    .fc .fc-daygrid-event .fc-event-time {
        display: none;
    }
}
</style>

@endsection

@section('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.20/index.global.min.js'></script>
<script>
    // Re-init feather icons first
    feather.replace();

    document.addEventListener('DOMContentLoaded', function() {
        // Data dari backend
        const periods = @json($periods ?? []);
        const prediction = @json($prediction ?? null);

        var calendarEl = document.getElementById('calendar');

        if (!calendarEl) {
            console.error('Calendar element not found');
            return;
        }

        // Build events array
        let events = [];

        // Add period events
        if (periods && periods.length > 0) {
            periods.forEach(period => {
                const startDate = period.start_date;
                let endDate = period.end_date;

                if (endDate) {
                    // Add one day to end_date for FullCalendar (exclusive end date)
                    const end = new Date(endDate);
                    end.setDate(end.getDate() + 1);
                    endDate = end.toISOString().split('T')[0];

                    events.push({
                        title: 'Periode Selesai',
                        start: startDate,
                        end: endDate,
                        backgroundColor: '#e91e63',
                        borderColor: '#e91e63',
                        textColor: '#ffffff'
                    });
                } else {
                    events.push({
                        title: 'Periode Berlangsung',
                        start: startDate,
                        backgroundColor: '#f06292',
                        borderColor: '#f06292',
                        textColor: '#ffffff'
                    });
                }
            });
        }

        // Add prediction events
        if (prediction) {
            if (prediction.next_period_date) {
                const predStart = new Date(prediction.next_period_date);
                const predEnd = new Date(predStart);
                predEnd.setDate(predEnd.getDate() + 7); // 7 days prediction

                events.push({
                    title: 'Prediksi Periode',
                    start: prediction.next_period_date,
                    end: predEnd.toISOString().split('T')[0],
                    backgroundColor: '#fbc02d',
                    borderColor: '#fbc02d',
                    textColor: '#ffffff'
                });
            }

            if (prediction.fertility_window_start && prediction.fertility_window_end) {
                const fertEnd = new Date(prediction.fertility_window_end);
                fertEnd.setDate(fertEnd.getDate() + 1);

                events.push({
                    title: 'Masa Subur',
                    start: prediction.fertility_window_start,
                    end: fertEnd.toISOString().split('T')[0],
                    backgroundColor: '#66bb6a',
                    borderColor: '#66bb6a',
                    textColor: '#ffffff'
                });
            }

            if (prediction.ovulation_date) {
                events.push({
                    title: 'Ovulasi',
                    start: prediction.ovulation_date,
                    backgroundColor: '#388e3c',
                    borderColor: '#388e3c',
                    textColor: '#ffffff'
                });
            }
        }

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'id',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,dayGridWeek'
            },
            buttonText: {
                today: 'Hari Ini',
                month: 'Bulan',
                week: 'Minggu'
            },
            events: events,
            displayEventTime: false,
            eventClick: function(info) {
                info.jsEvent.preventDefault();
            },
            height: 'auto',
            dayMaxEvents: true
        });

        calendar.render();

        // Ensure proper sizing when sidebar is toggled or on initial refresh
        function updateCalendarSize() {
            setTimeout(function() {
                try {
                    calendar.updateSize();
                } catch (e) {
                    // no-op
                }
            }, 260);
        }

        window.addEventListener('mf-sidebar-toggled', updateCalendarSize);
        window.addEventListener('resize', updateCalendarSize);
        updateCalendarSize();
    });
</script>
@endsection
