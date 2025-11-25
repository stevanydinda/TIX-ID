<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Schedule;
use App\Models\Ticket;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\TicketPayment;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facades\Pdf;
use illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TicketController extends Controller
{
    public function showSeats($scheduleId, $hourId)
    {
        $schedule = Schedule::find($scheduleId);
        // ambil jam yang indexnya sesusai params route
        $hour = $schedule['hours'][$hourId] ?? '';
        $soldSeats = Ticket::where('schedule_id', $scheduleId)->where('actived', 1)->where('date', now()->format('Y-m-d'))->pluck('rows_of_seats');

        $soldSeatsFormat = [];
        foreach($soldSeats as $key => $seat) {
            // karna $solseats bentuknya 2 dimensi jadi loop dua kali simpan ke array diatas untuk data 1 dimensi
            foreach ($seat as $item){
                array_push( $soldSeatsFormat, $item);

            }
        //pluck: ambil data hanya dari satu field/column kemudian disatukan di array
        //dd($soldSeatsFormat);

    }
    return view('schedule.row-seats', compact('schedule', 'hour','soldSeatsFormat'));

    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = Auth::user()->id;
        // ambil data ticket berdasarkan data siapa yang login
        $ticketActive = Ticket::where('user_id', $userId)->where('actived',1)->where('date',now()->format('Y-m-d'))->get();
        // ambil data ticket berdasarkan data siapa yang login, non-aktif dan kadaluwarsa
       $ticketNonActive = Ticket::where('user_id', $userId)->where('date','<>',now()->format('Y-m-d'))->get();

       //'<>' bukan sama dengan

       return view('ticket.index',compact('ticketActive', 'ticketNonActive'));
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
        $request->validate([
            'user_id'=>'required',
            'schedule_id'=>'required',
            'date'=>'required',
            'hour'=>'required',
            'rows_of_seats'=>'required',
            'quantity'=>'required',
            'total_price'=>'required',
            'service_fee'=>'required'
        ]);

        $createData = Ticket::create([
            'user_id'=>$request->user_id,
            'schedule_id'=>$request->schedule_id,
            'date'=>$request->date,
            'hour'=>$request->hour,
            'rows_of_seats'=>$request->rows_of_seats,
            'quantity'=>$request->quantity,
            'total_price'=>$request->total_price,
            'service_fee'=>$request->service_fee,
            'actived'=>0,
        ]);

        //karena ini diproses di JS jd return nya juga bentuk response JS (json)
        return response()->json([
            'message'=>'Berhasil membuat data tiket',
            'data'=> $createData
        ]);
    }

    public function ticketOrderPage($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with('schedule','schedule.cinema','schedule.movie')->first();
        $promos = Promo::where('actived',1)->get();
        return view('schedule.order', compact('ticket','promos'));

    }

    public function createBarcode(Request $request)
    {
        $kodeBarcode = 'TICKET' . $request->ticket_id;

        $qrImage = Qrcode::format('svg')
        ->size(300)
        ->margin(2)
        ->errorCorrection('H')
        ->generate($kodeBarcode);

        $fileName = $kodeBarcode . '.svg';
        $path = ('barcodes/' . $fileName);

        Storage::disk('public')->put($path, $qrImage);

        $creatData = TicketPayment::create([
            'ticket_id'=>$request->ticket_id,
            'qrcode'=>$path,
            'status'=>'process',
            'booked_date'=>now(),
        ]);

        $ticket = Ticket::find($request->ticket_id);
        $totalPrice = $ticket->total_price;

        if($request->promo_id != null){
            $promo = Promo::find($request->promo_id);
            if ($promo['type']=='percent'){
                $discount = $ticket['total_price'] * ($promo['discount'] / 100);
            } else{
                $discount = $promo['discount'];
            }
            $totalPrice = $ticket['total_price'] - $discount;
        }
        $updateTicket = Ticket::where('id', $request->ticket_id)->update([
            'promo_id'=>$request->promo_id,
            'total_price'=>$totalPrice,
        ]);

        return response()->json([
            'message'=>'Berhasil membuat pesanan tiket sementara !',
            'data'=>$creatData
        ]);
    }

    public function ticketPaymentPage($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with('schedule','promo','ticketPayment')->first();
        return view('schedule.payment', compact('ticket'));
    }

    public function updateStatusTicket(Request $request, $ticketId)
    {
        $updatePayment = TicketPayment::where('ticket_id', $ticketId)->update(['paid_date'=>now()]);
        $updateStatus = Ticket::where('id', $ticketId)->update(['actived'=> 1]);
        return redirect()->route('tickets.show', $ticketId);




    }
    /**
     * Display the specified resource.
     */
    public function show($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.movie', 'schedule.cinema', 'ticketPayment'])->first();
        return view('schedule.ticket', compact('ticket'));
    }


    public function exportPdf($ticketId)
    {
        // siapkan data yang akan ditampilkan di pdf, hasilnya harus bentuk array (to Array())
        $ticket = Ticket::where('id', $ticketId)->with(['schedule','schedule.movie','schedule.cinema','ticketPayment'])->first()->toArray();
        // buat nama variable yang akan digunakan di blade pdf
        view()->share('ticket',$ticket);
        // menentukan file blade yang akan dicetak dan dikirm ke datanya
        $pdf = Pdf::loadview('schedule.export-pdf',$ticket);
        //download pdf dengan nama tertentu
        $fileName = 'TICKET' . $ticketId . '.pdf';
        return $pdf->download($fileName);
    }


    public function dataChart()
    {
        // ambil bulan saat ini
        $month = now()->format('m');
        // hasil collection (get), dikelompokan berdasarkan booked_date
        // toarray() ubah collection menjadi array untuk memudahkan pengambilan data
        $tickets = Ticket::where('actived', 1)->whereHas('ticketPayment', function($q) use ($month){
            $q->whereMonth('booked_date', $month);
        })->get()->groupBy(function ($ticket){
            return Carbon::parse($ticket->ticketPayment->booked_date)->format('Y-m-d');
        })->toArray();
        //dd($tickets);
        // ambil key dari array assoc (tanggal)
        $labels = array_keys($tickets);
        // siapkan wadah untuk array yang akan berisi angka-angka jumlah data di tgl tersebut
        $data =[];
        foreach ($tickets as $ticketGroup){
            array_push($data, count($ticketGroup));
        }
        // fungsi akan diproses lewat js, kembalikan response bentuk json
        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        //
    }
}
