<?php

namespace App\Http\Controllers;

use App\Models\Bet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;

class BetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create()
    {
        return view('bets.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'sorteo' => ['nullable','string','max:255'],
            'number' => ['required','string','max:100'],
            'amount' => ['required','numeric','min:0'],
        ]);

        $data['user_id'] = Auth::id();

        $bet = Bet::create($data);

        // después generar voucher
        return $this->generateVoucher($bet);
    }

    protected function generateVoucher(Bet $bet)
    {
        $data = ['bet' => $bet];

        // Si está disponible la facade PDF de barryvdh/laravel-dompdf
        if (class_exists('\\Barryvdh\\DomPDF\\Facade\\Pdf') || class_exists('PDF')) {
            try {
                        try {
                            if (class_exists('PDF')) {
                                $pdf = \PDF::loadView('bets.voucher', $data);
                            } else {
                                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('bets.voucher', $data);
                            }

                            // Obtener el contenido PDF y guardarlo en storage
                            $output = $pdf->output();
                            $path = 'vouchers/voucher-' . $bet->id . '.pdf';
                            // Guardar en el disco público para poder acceder vía storage link
                            Storage::disk('public')->put($path, $output);
                            $bet->voucher_path = $path;
                            $bet->save();

                            // URL pública del voucher
                            $voucherUrl = asset('storage/' . $path);

                            // Si la petición espera JSON, devolver la URL en JSON
                            if (request()->expectsJson()) {
                                return response()->json(['voucher_url' => $voucherUrl]);
                            }

                            // En peticiones normales devolver el PDF y añadir la URL en un header
                            return response($output, 200, [
                                'Content-Type' => 'application/pdf',
                                'Content-Disposition' => 'attachment; filename="voucher-' . $bet->id . '.pdf"',
                                'X-Voucher-Url' => $voucherUrl,
                            ]);
                        } catch (\Exception $e) {
                            // fallthrough to try other methods
                        }
            } catch (\Exception $e) {
                // fallthrough
            }
        }

        // Si Dompdf no está instalado, intentar usar Dompdf directamente
        if (class_exists('Dompdf\\Dompdf')) {
            $html = View::make('bets.voucher', $data)->render();
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->render();
            $output = $dompdf->output();
            $path = 'vouchers/voucher-' . $bet->id . '.pdf';
            // Guardar en el disco público para poder acceder vía storage link
            Storage::disk('public')->put($path, $output);
            $bet->voucher_path = $path;
            $bet->save();

            $voucherUrl = asset('storage/' . $path);

            if (request()->expectsJson()) {
                return response()->json(['voucher_url' => $voucherUrl]);
            }

            return response($output, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="voucher-' . $bet->id . '.pdf"',
                'X-Voucher-Url' => $voucherUrl,
            ]);
        }

        // Fallback: mostrar la vista HTML del voucher con aviso y la URL pública si existe
        $path = $bet->voucher_path ?? null;
        $voucherUrl = $path ? asset('storage/' . $path) : null;

        return view('bets.voucher', array_merge($data, [
            'notice' => 'PDF no disponible en este entorno. Si deseas descargas PDF instala barryvdh/laravel-dompdf.',
            'voucher_url' => $voucherUrl,
        ]));
    }
}
