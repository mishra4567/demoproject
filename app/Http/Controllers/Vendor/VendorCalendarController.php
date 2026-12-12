<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\CalendarEvent;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VendorCalendarController extends BaseVendorController
{
        private function authorise(CalendarEvent $calendarEvent): void
    {
        abort_if((int) $calendarEvent->created_by !== (int) $this->vendorId(), 403);
    }
    public function index(Request $request)
    {
        return Inertia::render('Pages/Calendar/Index');
    }
    public function fetch(Request $request)
    {
        $events = CalendarEvent::where('vendor_id', $this->vendorId())
            ->where('status', 1)
            ->when($request->start, fn($q) =>
                $q->where('start_at', '>=', $request->start)
            )
            ->when($request->end, fn($q) =>
                $q->where('start_at', '<=', $request->end)
            )
            ->get()
            ->map(fn($event) => [
                'id'               => $event->id,
                'title'            => $event->title,
                'start'            => $event->start_at,
                'end'              => $event->end_at,
                'allDay'           => $event->all_day,
                'backgroundColor'  => $event->color,
                'borderColor'      => $event->color,
                'extendedProps'    => [
                    'description'          => $event->description,
                    'notify'               => $event->notify,
                    'notify_minutes_before'=> $event->notify_minutes_before,
                    'color'                => $event->color,
                ],
            ]);

        return response()->json($events);
    }
    public function save(Request $request)
    {
        return back()->with('success', 'Event saved successfully.');
    }
    public function status(){
        return back()->with('success', 'Status updated!');
    }
    public function destroy(){
        return back()->with('success', 'Event deleted successfully.');
    }
    public function restore(){
        return back()->with('success', 'Event restored successfully.');
    }
    public function parmanentDelete(){
        return back()->with('success', 'Event permanently deleted successfully.');
    }
    public function bulk(){
        return back()->with('success', 'Bulk action performed successfully.');
    }
}
