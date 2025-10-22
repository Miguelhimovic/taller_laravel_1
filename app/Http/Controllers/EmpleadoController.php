<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empleado;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mailer\Transport;
use Dompdf\Dompdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class EmpleadoController extends Controller
{
    public function index()
    {
        return view('empleados');
    }

    public function procesar(Request $request)
    {
        $empleados = [];
        foreach($request->input('empleados', []) as $emp) {
            if (is_array($emp)) {
                $empleado = new Empleado($emp['nombre'] ?? '', $emp['salario'] ?? 0, $emp['departamento'] ?? '');

                $empleado->salarioNeto = $this->salarioNetoColombia($empleado->salario);
                $empleado->salarioInteresCompuesto = $this->interesCompuestoSalario($empleado->salario, 0.05, 3);

                $empleados[] = $empleado;
            }
        }

        // Guardar datos en sesión para PDF y correo
        session(['empleados_pdf_data' => $empleados]);

        $dept_sum = [];
        $dept_count = [];
        foreach ($empleados as $e) {
            $dept_sum[$e->departamento] = ($dept_sum[$e->departamento] ?? 0) + $e->salario;
            $dept_count[$e->departamento] = ($dept_count[$e->departamento] ?? 0) + 1;
        }
        $dept_avg = [];
        foreach ($dept_sum as $dept => $sum) {
            $dept_avg[$dept] = $dept_count[$dept] ? ($sum / $dept_count[$dept]) : 0;
        }

        $max_dept = '';
        if (count($dept_avg)) {
            $max_dept = array_keys($dept_avg, max($dept_avg))[0];
        }

        $sobre_prom = [];
        foreach ($empleados as $e) {
            if (isset($dept_avg[$e->departamento]) && $e->salario > $dept_avg[$e->departamento]) {
                $sobre_prom[] = $e;
            }
        }

        return view('empleados', compact('empleados', 'dept_avg', 'max_dept', 'sobre_prom'));
    }

    // Métodos matemáticos
    public function interesCompuestoSalario($salario, $tasa, $años)
    {
        return $salario * pow((1 + $tasa), $años);
    }

    public function salarioNetoColombia($salarioBruto)
    {
        $deduccionLey = 0.08;
        return $salarioBruto * (1 - $deduccionLey);
    }

    // Envío de correo con resumen de empleados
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

        $empleados = session('empleados_pdf_data', []);

        $content = view('empleados_pdf', compact('empleados'))->render();

        $email = (new Email())
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->to('luismigueltorrescardona@gmail.com')
            ->subject('Reporte de Empleados')
            ->html($content);

        $mailer->send($email);

        return back()->with('mensaje', 'Correo enviado exitosamente.');
    }

    // Generar PDF con resumen de empleados
    public function generarPdf(): Response
    {
        $empleados = session('empleados_pdf_data', []);

        $dompdf = new Dompdf();

        $html = view('empleados_pdf', compact('empleados'))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="reporte_empleados.pdf"');
    }
}
