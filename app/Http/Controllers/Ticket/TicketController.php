<?php

namespace App\Http\Controllers\Ticket;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ticket\TicketCreateRequest;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TicketController extends Controller
{

    public function home(){
        $user = auth()->user();

        $ticketCount = [
            "all" =>$user->tickets()->count(),
            "waiting" =>$user->tickets()->where('status','waiting')->count(),
            "accepted" =>$user->tickets()->where('status','accepted')->count(),
            "closed" =>$user->tickets()->where('status','closed')->count(),
        ];

        $tickets = $user->tickets()->orderBy('created_at','desc')->take(5)->get();
        return Inertia::render('app/Dashboard' , [
            "ticketCount" => $ticketCount,
            "tickets" => $tickets
        ]);
    }






    public function create(TicketCreateRequest $request)
    {
        $inputs = $request->validated();
        if ($request->hasFile('file')) {
            $inputs["file"] = $request->file("file")->storeAs("tickets",
            $request->file("file")->getClientOriginalName() , "public");
        }

        auth()->user()->tickets()->create(
            $inputs
        );


        return redirect()->route('ticket.home')
            ->with('success', 'تیکت شما با موفقیت ثبت شد.');
    }


    public function index(Request $request)
    {
        $user = auth()->user();

        // Base Query
        $query = $user->tickets();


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
            in_array($request->status, ['waiting' , 'accepted' , 'approve' , 'rejected' , 'closed'])) {

            $query->where('status', $request->status);
        }

        // Tickets
        $tickets = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistics
        $stats = [
            'total' => $user->tickets()->count(),

            'waiting' => $user->tickets()
                ->where('status', 'waiting')
                ->count(),

            'answered' => $user->tickets()
                ->where('status', 'answered')
                ->count(),

            'closed' => $user->tickets()
                ->where('status', 'closed')
                ->count(),
        ];

        return Inertia::render('app/tickets/Index', [
            'tickets' => $tickets,
            'stats' => $stats,

            'filters' => [
                'search' => $request->search ?? '',
                'status' => $request->status ?? '',
            ],
        ]);
    }


    public function show(Ticket $ticket)
    {
        // بررسی مالکیت تیکت
        abort_unless(
            $ticket->user_id === auth()->id(),
            403
        );

        // دریافت اطلاعات تیکت، کاربر و پیام‌ها
        $ticket->load([
            'user',
            'messages.user'
        ]);

        return Inertia::render('app/tickets/Show', [
            'ticket' => $ticket,
        ]);
    }

}
