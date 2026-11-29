<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Symfony\Component\HttpFoundation\Response;

class RejectFormTrap
{
    /**
     * El campo ct_extra va vacío. Si un envío lo trae relleno, se descarta
     * sin guardar ni enviar nada, y la respuesta parece un envío normal.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $trap = $request->input('ct_extra');

        if (is_string($trap) && trim($trap) !== '') {
            return $this->discard($request);
        }

        return $next($request);
    }

    private function discard(Request $request): Response
    {
        if ($request->routeIs('blogs.comments.store')) {
            return redirect()
                ->back()
                ->with('success', 'Hemos recibido tu comentario. Lo publicaremos cuando lo revisemos.');
        }

        if ($request->routeIs('contacto.store')) {
            return redirect()
                ->route('contacto')
                ->with('success', 'Hemos recibido tu mensaje. Te responderemos lo antes posible.');
        }

        if ($request->routeIs('password.email')) {
            return redirect()
                ->back()
                ->with('status', __(Password::RESET_LINK_SENT));
        }

        if ($request->routeIs('reservation.lookup.submit')) {
            return redirect()
                ->back()
                ->withErrors([
                    'external_ref' => 'No hemos encontrado una reserva con esos datos.',
                ]);
        }

        return redirect()
            ->back()
            ->withErrors([
                'form' => 'No se ha podido enviar el formulario. Vuelve a intentarlo.',
            ]);
    }
}
