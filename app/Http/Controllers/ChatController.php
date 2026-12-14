<?php

namespace App\Http\Controllers;

use App\Models\Conversacion;
use App\Models\Mensaje;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ChatController extends Controller
{
    // LISTADO DE CONVERSACIONES DEL USUARIO
    public function index(Request $request): Response
    {
        $user = $this->usuario($request);

        $conversaciones = Conversacion::query()
            ->whereHas('users', fn ($query) => $query->where('users.id', $user->id))
            ->with([
                'users' => fn ($query) => $query->select('users.id', 'users.name'),
                'ultimoMensaje',
            ])
            ->withCount([
                'mensajes as no_leidos' => fn ($query) => $query
                    ->where('user_id', '!=', $user->id)
                    ->whereNull('leido_en'),
            ])
            ->orderByDesc('updated_at')
            ->get()
            ->map(function (Conversacion $conversacion) use ($user): array {
                $otro = $conversacion->users->firstWhere('id', '!=', $user->id);
                $ultimo = $conversacion->ultimoMensaje;

                return [
                    'id' => $conversacion->id,
                    'otro_usuario' => $otro ? [
                        'id' => $otro->id,
                        'name' => $otro->name,
                    ] : null,
                    'ultimo_mensaje' => $ultimo ? [
                        'cuerpo' => Str::limit($ultimo->cuerpo, 60),
                        'hora' => $ultimo->created_at?->format('H:i'),
                        'propio' => $ultimo->user_id === $user->id,
                    ] : null,
                    'no_leidos' => (int) $conversacion->getAttribute('no_leidos'),
                ];
            });

        return Inertia::render('chat/Index', [
            'conversaciones' => $conversaciones,
            'usuarios' => User::query()
                ->whereKeyNot($user->id)
                ->orderBy('name')
                ->get(['id', 'name', 'email']),
        ]);
    }

    // CREAR (O REUTILIZAR) UNA CONVERSACIÓN DIRECTA CON OTRO USUARIO
    public function store(Request $request): RedirectResponse
    {
        $user = $this->usuario($request);

        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id', Rule::notIn([$user->id])],
        ]);

        $ids = [$user->id, (int) $validated['user_id']];
        sort($ids);

        $conversacion = Conversacion::firstOrCreate([
            'clave' => implode(':', $ids),
        ]);

        $conversacion->users()->syncWithoutDetaching($ids);

        return to_route('chat.show', $conversacion);
    }

    // CONVERSACIÓN ABIERTA
    public function show(Request $request, Conversacion $conversacion): Response
    {
        $user = $this->usuario($request);
        $this->autorizar($conversacion, $user);

        $conversacion->mensajes()
            ->where('user_id', '!=', $user->id)
            ->whereNull('leido_en')
            ->update(['leido_en' => now()]);

        $mensajes = $conversacion->mensajes()
            ->with('user:id,name')
            ->orderBy('id')
            ->get()
            ->map(fn (Mensaje $mensaje): array => $this->serializar($mensaje, $user->id));

        $otro = $conversacion->users()
            ->where('users.id', '!=', $user->id)
            ->first(['users.id', 'users.name']);

        return Inertia::render('chat/Show', [
            'conversacion' => [
                'id' => $conversacion->id,
                'otro_usuario' => $otro ? [
                    'id' => $otro->id,
                    'name' => $otro->name,
                ] : null,
            ],
            'mensajes' => $mensajes,
        ]);
    }

    // GUARDAR UN MENSAJE EN LA CONVERSACIÓN
    public function storeMensaje(Request $request, Conversacion $conversacion): RedirectResponse
    {
        $user = $this->usuario($request);
        $this->autorizar($conversacion, $user);

        $validated = $request->validate([
            'cuerpo' => ['required', 'string', 'max:2000'],
        ]);

        $conversacion->mensajes()->create([
            'user_id' => $user->id,
            'cuerpo' => trim($validated['cuerpo']),
        ]);

        $conversacion->touch();

        return back();
    }

    // POLLING: MENSAJES NUEVOS DESPUÉS DE UN ID
    public function mensajes(Request $request, Conversacion $conversacion): JsonResponse
    {
        $user = $this->usuario($request);
        $this->autorizar($conversacion, $user);

        $despues = max(0, $request->integer('despues'));

        $conversacion->mensajes()
            ->where('user_id', '!=', $user->id)
            ->whereNull('leido_en')
            ->update(['leido_en' => now()]);

        $mensajes = $conversacion->mensajes()
            ->with('user:id,name')
            ->where('id', '>', $despues)
            ->orderBy('id')
            ->limit(100)
            ->get()
            ->map(fn (Mensaje $mensaje): array => $this->serializar($mensaje, $user->id));

        return response()->json(['mensajes' => $mensajes]);
    }

    private function usuario(Request $request): User
    {
        $user = $request->user();

        if (! $user instanceof User) {
            abort(401);
        }

        return $user;
    }

    private function autorizar(Conversacion $conversacion, User $user): void
    {
        abort_unless(
            $conversacion->users()->where('users.id', $user->id)->exists(),
            403,
        );
    }

    /**
     * @return array{id: int, cuerpo: string, user_id: int, autor: string|null, hora: string|null, fecha: string|null, propio: bool}
     */
    private function serializar(Mensaje $mensaje, int $userId): array
    {
        return [
            'id' => $mensaje->id,
            'cuerpo' => $mensaje->cuerpo,
            'user_id' => $mensaje->user_id,
            'autor' => $mensaje->user?->name,
            'hora' => $mensaje->created_at?->format('H:i'),
            'fecha' => $mensaje->created_at?->format('d/m/Y H:i'),
            'propio' => $mensaje->user_id === $userId,
        ];
    }
}
