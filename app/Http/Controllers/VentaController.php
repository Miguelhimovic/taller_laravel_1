<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mailer\Transport;
use Dompdf\Dompdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class VentaController extends Controller
{
    public function index()
    {
        return view('ventas');
    }

    public function procesar(Request $request)
    {
        $ventas = [];
        $input = $request->input('ventas', []);
        if (!is_array($input)) {
            return back()->withErrors(['formato' => 'La entrada de ventas es inválida.']);
        }

        foreach($input as $v) {
            if (is_array($v)) {
                $ventas[] = new Venta(
                    $v['id'] ?? '',
                    $v['cliente'] ?? '',
                    $v['producto'] ?? '',
                    $v['cantidad'] ?? 0,
                    $v['precio'] ?? 0,
                    $v['fecha'] ?? ''
                );
            }
        }

        // Guardar ventas en sesión para usar en correo y PDF
        session(['ventas_pdf_data' => $ventas]);

        $total_ventas = count($ventas);

        $gasto_cliente = [];
        foreach ($ventas as $v) {
            $gasto_cliente[$v->cliente] = ($gasto_cliente[$v->cliente] ?? 0) + ($v->cantidad * $v->precio);
        }
        $max_cliente = '';
        if (count($gasto_cliente)) {
            $max_cliente = array_keys($gasto_cliente, max($gasto_cliente))[0];
        }

        $prod_cant = [];
        foreach ($ventas as $v) {
            $prod_cant[$v->producto] = ($prod_cant[$v->producto] ?? 0) + $v->cantidad;
        }
        $top_producto = '';
        if (count($prod_cant)) {
            $top_producto = array_keys($prod_cant, max($prod_cant))[0];
        }

        $totalesPorCliente = $this->totalVentasPorCliente($ventas);
        $totalesPorDia = $this->ventasPorDia($ventas);

        return view('ventas', compact('ventas', 'total_ventas', 'max_cliente', 'top_producto', 'totalesPorCliente', 'totalesPorDia'));
    }

    public function totalVentasPorCliente(array $ventas)
    {
        $totales = [];
        foreach ($ventas as $venta) {
            $totales[$venta->cliente] = ($totales[$venta->cliente] ?? 0) + ($venta->cantidad * $venta->precio);
        }
        return $totales;
    }

    public function ventasPorDia(array $ventas)
    {
        $ventasDia = [];
        foreach ($ventas as $venta) {
            $fecha = substr($venta->fecha, 0, 10);
            $ventasDia[$fecha] = ($ventasDia[$fecha] ?? 0) + ($venta->cantidad * $venta->precio);
        }
        return $ventasDia;
    }

    public function enviarCorreo(Request $request): RedirectResponse
    {
        $dsn = sprintf(
            'smtp://%s:%s@%s:%s',
            urlencode(config('mail.mailers.smtp.username')),
            urlencode(config('mail.mailers.smtp.password')),
            config('mail.mailers.smtp.host'),
            config('mail.mailers.smtp.port')
        );

        $transport = Transport::fromDsn($dsn);
        $mailer = new Mailer($transport);

        $ventas = session('ventas_pdf_data', []);

        $content = view('ventas_pdf', compact('ventas'))->render();

        $email = (new Email())
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->to('luismigueltorrescardona@gmail.com')
            ->subject('Reporte de Ventas')
            ->html($content);

        $mailer->send($email);

        return back()->with('mensaje', 'Correo enviado exitosamente.');
    }

    public function generarPdf(): Response
    {
        $ventas = session('ventas_pdf_data', []);

        $dompdf = new Dompdf();

        $html = view('ventas_pdf', compact('ventas'))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="reporte_ventas.pdf"');
    }
}
