@extends('layouts.app') 
@section('title', 'Agenda') 
@section('content')

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                <i class="fa-solid fa-calendar-alt text-electric-blue mr-3"></i> Agenda de Horários
            </h2>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('appointments.create') }}" class="inline-flex items-center px-4 py-2 bg-electric-blue border border-transparent rounded-xl shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none transition-all hover-lift">
                <i class="fa-solid fa-plus mr-2"></i> Novo Agendamento (Balcão)
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-dark-card rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 relative">
        @if(session('success'))
            <div class="mb-6 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-xl relative" role="alert" x-data="{ show: true }" x-show="show">
                <span class="block sm:inline">{{ session('success') }}</span>
                <button @click="show = false" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        <!-- FullCalendar Element -->
        <div id="calendar" class="fc-theme-tailwind text-gray-900 dark:text-gray-100"></div>
    </div>
</div>

<!-- Scripts FullCalendar -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var isMobile = window.innerWidth < 768;

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: isMobile ? 'timeGridDay' : 'timeGridWeek',
        locale: 'pt-br',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: isMobile ? 'timeGridDay,listWeek' : 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        slotMinTime: '08:00:00',
        slotMaxTime: '22:00:00',
        allDaySlot: false,
        events: '/appointments/api',
        eventClick: function(info) {
            info.jsEvent.preventDefault();
            if (info.event.url) {
                window.location.href = info.event.url;
            }
        },
        windowResize: function(view) {
            if (window.innerWidth < 768) {
                calendar.changeView('timeGridDay');
            } else {
                calendar.changeView('timeGridWeek');
            }
        }
    });
    calendar.render();
});
</script> 
<style> 
/* Custom Tailwind styling for FullCalendar */ 
.fc-theme-standard td, .fc-theme-standard th { 
    border-color: #e5e7eb; 
}
.dark .fc-theme-standard td, .dark .fc-theme-standard th { 
    border-color: #374151; 
} 
.fc-col-header-cell-cushion, .fc-daygrid-day-number { 
    text-decoration: none; 
    color: inherit; 
    font-weight: 600;
} 
.fc-event { 
    cursor: pointer; 
    border: none; 
    border-radius: 6px; 
    padding: 2px;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
} 
.fc-timegrid-event .fc-event-main { padding: 4px; }
.fc .fc-button-primary {
    background-color: var(--color-electric-blue, #0057ff);
    border-color: var(--color-electric-blue, #0057ff);
    border-radius: 0.5rem;
    text-transform: capitalize;
}
.fc .fc-button-primary:hover {
    background-color: #0b5ed7;
    border-color: #0a58ca;
}
.fc .fc-button-primary:not(:disabled):active, .fc .fc-button-primary:not(:disabled).fc-button-active {
    background-color: #0a58ca;
    border-color: #0a53be;
}
/* Melhorias para dispositivos móveis */
@media (max-width: 767px) {
    .fc-header-toolbar {
        flex-direction: column;
        gap: 12px;
    }
    .fc-toolbar-title {
        font-size: 1.25rem !important;
        text-align: center;
    }
    .fc-toolbar-chunk {
        display: flex;
        justify-content: center;
        width: 100%;
    }
}
</style>
@endsection
