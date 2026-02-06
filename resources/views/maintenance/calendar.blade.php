@extends('layouts.app', ['title' => 'Maintenance Calendar'], ['activePage' => 'calendar'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Maintenance Calendar',
    'icon' => 'fas fa-calendar-alt',
    'breadcrumb' => [['text' => 'Calendar']]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-12 d-flex justify-content-center">
                            <select id="site-filter" class="form-control form-select mb-3" style="width: 200px;">
                                <option value="">All Sites</option>
                                @foreach($sites as $site)
                                    <option value="{{ $site->id }}">{{ $site->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-12 pb-5 mb-5">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for creating a task -->
<div class="modal fade" id="taskModal" tabindex="-1" aria-labelledby="taskModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="taskForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Create Maintenance Task</h3>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" style="font-size:38px;">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="scheduled_at" id="scheduled_date">
                    <div class="mb-3">
                        <label for="parking_space_id" class="form-label">Site</label>
                        <select name="parking_space_id" id="parking_space_id" class="form-control" required>
                            <option>Select Site</option>
                            @foreach ($sites as $site)
                                <option value="{{ $site->id }}">{{ $site->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="equipment_id" class="form-label">Equipment</label>
                        <select name="equipment_id" id="equipment_id" class="form-control" required>
                            <option>Select Equipment</option>
                            @foreach ($equipments as $eqp)
                                <option value="{{ $eqp->id }}">{{ $eqp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="title" class="form-label">Task Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Task Description</label>
                        <textarea type="text" class="form-control" id="description" name="description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="assigned_to" class="form-label">Assign To</label>
                        <select name="assigned_to" id="assigned_to" class="form-control" required>
                            <option>Select User</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Add more fields as needed -->
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Create Task</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('css')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush


@push('js')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    /*document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listWeek'
            },
            editable: true, // ✅ Enable drag & drop
            events: "{{ route('maintenance.calendar.events') }}",

            eventClick: function(info) {
                if (info.event.url) {
                    window.open(info.event.url, '_blank');
                    info.jsEvent.preventDefault();
                }
            },

            eventDrop: function(info) {
                const taskId = info.event.id;
                const newDate = info.event.start.toISOString().slice(0, 10); // format: YYYY-MM-DD

                fetch(`/maintenance-tasks/${taskId}/reschedule`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        rescheduled_date: newDate
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        alert('Rescheduling failed!');
                        info.revert(); // revert the event to original date
                    }
                })
                .catch(error => {
                    console.error('Reschedule error:', error);
                    info.revert(); // revert the event on error
                });
            }
        });

        calendar.render();
    });*/
</script>

<script>
    /*document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listWeek'
            },
            editable: true,
            selectable: true, // Enable date click
            events: "{{ route('maintenance.calendar.events') }}",

            eventClick: function (info) {
                if (info.event.url) {
                    window.open(info.event.url, '_blank');
                    info.jsEvent.preventDefault();
                }
            },

            eventDrop: function (info) {
                const taskId = info.event.id;
                const newDate = info.event.start.toISOString().slice(0, 10);

                fetch(`/maintenance-tasks/${taskId}/reschedule`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        rescheduled_date: newDate
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            alert('Rescheduling failed!');
                            info.revert();
                        }
                    })
                    .catch(error => {
                        console.error('Reschedule error:', error);
                        info.revert();
                    });
            },

            dateClick: function (info) {
                // Open modal on date click
                const modal = new bootstrap.Modal(document.getElementById('taskModal'));
                document.getElementById('scheduled_date').value = info.dateStr;
                modal.show();
            }
        });

        calendar.render();

        // Handle form submit
        const form = document.getElementById('taskForm');
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(form);
            formData.append('_token', '{{ csrf_token() }}');
            fetch("{{ route('maintenance-tasks.calendar-create') }}", {
                method: 'POST',
                headers: {
                    //'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const modalEl = document.getElementById('taskModal');
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        modal.hide();
                        form.reset();
                        calendar.refetchEvents(); // Refresh calendar
                    } else {
                        alert('Failed to create task!');
                    }
                })
                .catch(error => {
                    console.error('Create task error:', error);
                    alert('Error occurred!');
                });
        });
    });*/
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');
        const siteFilter = document.getElementById('site-filter');

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listWeek'
            },
            editable: true,
            selectable: true,

            events: function (fetchInfo, successCallback, failureCallback) {
                const siteId = siteFilter ? siteFilter.value : '';
                const url = "{{ route('maintenance.calendar.events') }}?site_id=" + encodeURIComponent(siteId || '');

                fetch(url)
                    .then(response => response.json())
                    .then(events => successCallback(events))
                    .catch(error => failureCallback(error));
            },

            eventClick: function (info) {
                if (info.event.url) {
                    window.open(info.event.url, '_blank');
                    info.jsEvent.preventDefault();
                }
            },

            eventDrop: function (info) {
                const taskId = info.event.id;
                const newDate = info.event.start.toISOString().slice(0, 10);

                fetch(`/maintenance-tasks/${taskId}/reschedule`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ rescheduled_date: newDate })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            alert('Rescheduling failed!');
                            info.revert();
                        }
                    })
                    .catch(error => {
                        console.error('Reschedule error:', error);
                        info.revert();
                    });
            },

            dateClick: function (info) {
                const modal = new bootstrap.Modal(document.getElementById('taskModal'));
                document.getElementById('scheduled_date').value = info.dateStr;
                modal.show();
            }
        });

        calendar.render();

        // Site filter change
        if (siteFilter) {
            siteFilter.addEventListener('change', function () {
                calendar.refetchEvents();
            });
        }

        // Handle form submit
        const form = document.getElementById('taskForm');
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(form);
            formData.append('_token', '{{ csrf_token() }}');

            // Optional: Append site_id to form if dropdown exists
            if (siteFilter && siteFilter.value) {
                formData.append('site_id', siteFilter.value);
            }

            fetch("{{ route('maintenance-tasks.calendar-create') }}", {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const modalEl = document.getElementById('taskModal');
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        modal.hide();
                        form.reset();
                        calendar.refetchEvents();
                    } else {
                        alert(data.message || 'Failed to create task!');
                    }
                })
                .catch(error => {
                    console.error('Create task error:', error);
                    alert('Error occurred!');
                });
        });
    });
</script>
@endpush
