<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Listar las notificaciones del usuario.
     */
    public function index()
    {
        $notifications = auth()->user()->notifications()
            ->orderBy('read', 'asc') // No leídas primero
            ->orderBy('created_at', 'desc') // Más recientes primero
            ->get();

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Marcar una notificación como leída y redirigir al enlace.
     */
    public function read(Notification $notification)
    {
        // Validar que le pertenezca al usuario
        if ($notification->user_id !== auth()->id()) {
            abort(403, 'No tienes autorización para realizar esta acción.');
        }

        $notification->update(['read' => true]);

        if ($notification->link) {
            return redirect($notification->link);
        }

        return redirect()->back();
    }

    /**
     * Marcar todas las notificaciones del usuario como leídas.
     */
    public function readAll()
    {
        auth()->user()->notifications()
            ->where('read', false)
            ->update(['read' => true]);

        return redirect()->back()->with('success', 'Todas las notificaciones han sido marcadas como leídas.');
    }
}
