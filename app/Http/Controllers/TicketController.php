<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Schedule;
use App\Models\Ticket;
use App\Models\TicketPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\PDF;

class TicketController extends Controller
{
    public function showSeats($scheduleId, $hourId)
    {
        // dd($scheduleId, $hourId);
        $schedule = schedule::where('id', $scheduleId)->with('cinema')->first();
        // jika tidak ada data jam maka default nilai kosong
        $hour = $schedule['hours'][$hourId] ?? '-';
        // ammbil kursi di tiket sesuai dengan jam, tanggal, dan sudah bayar
        $seats = Ticket::whereHas('ticketPayment', function($q){
            // whereDate : mencari berdasarkan tanggal
            $q->whereDate('paid_date', now()->format('Y-m-d'));
            // pluck(): mengambil dari satu field, bedanya dengan value() kalau value () ambil 1 data pertama dari field tersebut, kalau pluck() ambil semua data dari field tersebut
        })->whereTime('hours', $hour)->pluck('rows_of_seats');
        $seatsFormat = array_merge(...$seats);
        // spread operator : mengeluarkan nilai array
        // dd($seatsFormat);
        return view('schedules.show-seats', compact('schedule', 'hour', 'seatsFormat'));
    }

    public function chartData(){
        // ambil data bulan ini
        $month = now()->format('m');
        $tickets = Ticket::whereHas('ticketPayment', function($q) use($month){
            // wheere month berdasarkan bulan.
            $q->whereMonth('paid_date', $month);
        })->get()->groupBy(function($ticket){
            return \Carbon\Carbon::parse($ticket->ticketpayment->paid_date)->format('Y-m-d');
        })->toArray();
        $labels = array_keys($tickets);
        $data = [];
        foreach($tickets as $item){
            // simpan hasil count() ke array data
            array_push($data, count($item));
        }
        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);

    }

            public function exportpdf($ticketid)
        {
            $ticket = Ticket::where('id', $ticketid)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'promo', 'ticketPayment'])->first()->toArray();
            // buat insisal nama untuk digunakan file blade
            view()->share('ticket', $ticket);
            // generate file blade yang akan di cetak .pdf
            $pdf = Pdf::loadView('schedules.export-pdf', $ticket);
            // pdf dengan name teruentu
            $filename = 'TICKET' . $ticket['id'] . '.pdf';
            return $pdf->download($filename);
        }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ticketActive = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date', now()->format('Y-m-d'))->where('paid_date','<>', null);
        })->get();
        $ticketNonActive = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date', '<', now()->format('Y-m-d'))->where('paid_date','<>', null);
        })->get();

        return view('tickets.index', compact('ticketActive', 'ticketNonActive',));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'user_id' => 'required',
            'schedule_id' => 'required',
            'hours' => 'required',
            'total_price' => 'required',
            'quantity' => 'required',
            'rows_of_seats' => 'required',
        ]);

        $createData = Ticket::create([
            'user_id' => $request->user_id,
            'schedule_id' => $request->schedule_id,
            'hours' => $request->hours,
            'total_price' => $request->total_price,
            'quantity' => $request->quantity,
            'rows_of_seats' => $request->rows_of_seats,
            'actived' => 0, // sudah bayar, diubah ke 1
            'date' => now(),
        ]);

        return response()->json([
            'message' => 'berhasil membuat tiket',
            'data' => $createData,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function ticketOrder($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule.movie', 'schedule.cinema'])->first();
        $promos = Promo::where('actived', 1)->get();

        return view('schedules.order', compact('ticket', 'promos'));
    }

    public function ticketPayment(Request $request)
    {
        $kodeBarcode = 'TICKET'.$request->ticket_id;

        $qrImage = QrCode::format('svg')->size(300)->margin(2)->errorCorrection('H')->generate($kodeBarcode);

        // penamaan
        $filename = $kodeBarcode.'.svg';
        $path = 'barcode/'.$filename;
        Storage::disk('public')->put($path, $qrImage);

        $createData = TicketPayment::create([
            'ticket_id' => $request->ticket_id,
            'barcode' => $path,
            'status' => 'process',
            'booked_date' => now(),
        ]);

        $ticket = Ticket::find($request->ticket_id);
        $totalPrice = $ticket['total_price'];

        if ($request->promo_id != null) {
            $promo = Promo::find($request->promo_id);
            if ($promo['type'] == 'percent') {
                $discount = $promo['discount'];
            } else {
                $discount = $promo['discount'];
            }
            $totalPrice = $ticket['total_price'] - $discount;

            $updateTicket = Ticket::where('id', $request->ticket_id)->update([
                'promo_id' => $request->promo_id,
                'total_price' => $totalPrice,
            ]);
        }

        return response()->json([
            'message' => 'berhasil',
            'data' => $createData,
            'qrimage' => $qrImage,
        ]);
    }

    public function ticketPaymentPage($ticketid)
    {
        $ticket = Ticket::where('id', $ticketid)->with(['promo', 'ticketPayment', 'schedule'])
        // first() ngambil satu data saja
            ->first();

        return view('schedules.payment', compact('ticket'));
    }

    public function paymentProof($ticketId)
    {
        $updateData = Ticket::where('id', $ticketId)->update([
            'actived' => 1,
        ]);
        $supportPayment = TicketPayment::where('ticket_id', $ticketId)->update([
            'paid_date' => now(),
        ]);

        return redirect()->route('tickets.receipt', $ticketId);
    }

    public function ticketReceipt($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with('schedule', 'schedule.cinema', 'schedule.movie', 'ticketPayment')->first();

        return view('schedules.receipt', compact('ticket'));
    }

}
