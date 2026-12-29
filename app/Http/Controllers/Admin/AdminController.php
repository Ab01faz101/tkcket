<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Ticket\MessageRequest;
use App\Jobs\SendTicketToWebservice;
use App\Models\Ticket;
use App\Models\WebserviceLog;
use App\Notifications\TicketStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index(){
        $tickets = Ticket::orderBy("created_at", "DESC")->take(5)->get();

        $ticketCount = [
            "all" => Ticket::count(),
            "waiting" => Ticket::where('status','waiting')->count(),
            "accepted" => Ticket::where('status','accepted')->count(),
            "closed" => Ticket::where('status','closed')->count(),
        ];


        $webserviceLogs = WebserviceLog::latest()
            ->take(50)
            ->get();

        return Inertia::render('admin/home' , [
            "ticketCount" => $ticketCount,
            "tickets" => $tickets,
            "webserviceLogs" => $webserviceLogs,
        ]);
    }

    public function show(Ticket $ticket){
        $ticket->load([
            'user',
            'messages.user'
        ]);

        return Inertia::render('admin/tickets/Show', [
            'ticket' => $ticket,
        ]);
    }


    public function acceptTicket(MessageRequest $request, Ticket $ticket)
    {
        $ticket->messages()->create(["user_id" => auth()->user()->id, "message" => $request->message]);
        // admin limit
        if (Gate::allows('admin-limit')) {
            if ($ticket->status == 'waiting') {
                if ($request->boolean('status')) {
                    $ticket->update(['status' => 'accepted']);
                } else {
                    $ticket->update(['status' => 'rejected']);
                }
            }
        }

        if (Gate::allows('admin-full')) {
            if ($request->boolean('status')) {
                $ticket->update([
                    'status' => 'approved'
                ]);

                SendTicketToWebservice::dispatch($ticket->id)
                    ->afterCommit();

            } elseif (!$request->boolean('status')) {
                $ticket->update([
                    'status' => 'rejected'
                ]);
            }
        }


        $ticket->user->notify(
            new TicketStatusNotification(
                $ticket->status,
                $ticket->id
            )
        );


        return redirect()->route('admin.ticket.home')
            ->with('success', 'تیکت شما با موفقیت ثبت شد.');
    }


    public function tickets(Request $request){
        // Base Query
        $query = Ticket::query();


        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%");
            });
        }

        // Status Filter
        if ($request->filled('status') &&
            in_array($request->status, ['waiting' , 'accepted' , 'approved' , 'rejected' , 'closed'])) {

            $query->where('status', $request->status);
        }

        // Tickets
        $tickets = $query->with("user")
            ->latest()
            ->get();

        // Statistics
        $stats = [
            'total' => Ticket::count(),

            'waiting' => Ticket::where('status', 'waiting')
                ->count(),

            'answered' => Ticket::where('status', 'answered')
                ->count(),

            'closed' => Ticket::where('status', 'closed')
                ->count(),
        ];

        return Inertia::render('admin/tickets/Index', [
            'tickets' => $tickets,
            'stats' => $stats,

            'filters' => [
                'search' => $request->search ?? '',
                'status' => $request->status ?? '',
            ],
        ]);
    }


    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'tickets' => ['required', 'array', 'min:1'],
            'tickets.*' => ['required', 'integer', 'distinct', 'exists:tickets,id'],
            'status' => ['required', 'in:accepted,approved,closed,rejected'],
        ]);


        if (
            $validated['status'] === 'approvedd' &&
            !$request->user()->permissions()->where('name', 'full')->exists()
        ) {
            abort(403, 'شما مجوز تایید نهایی تیکت‌ها را ندارید.');
        }


        DB::transaction(function () use ($validated) {
            Ticket::whereIn('id', $validated['tickets'])
                ->update([
                    'status' => $validated['status'],
                ]);
        });

        return back()->with('success', 'وضعیت تیکت‌های انتخاب‌شده با موفقیت تغییر کرد.');
    }

}
