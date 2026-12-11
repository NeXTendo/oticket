<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organizer;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrganizerController extends Controller
{
    public function index(): JsonResponse
    {
        $organizers = Organizer::query()
            ->with('user:id,name,email')
            ->withCount('events')
            ->orderByDesc('created_at')
            ->paginate(25);

        $organizers->getCollection()->transform(fn (Organizer $organizer): array => $this->payload($organizer));

        return response()->json($organizers);
    }

    public function show(Organizer $organizer): JsonResponse
    {
        return response()->json([
            'data' => $this->payload($organizer->load('user:id,name,email')->loadCount('events')),
            'events' => $organizer->events()
                ->withCount('orders')
                ->orderByDesc('starts_at')
                ->limit(10)
                ->get(['id', 'organizer_id', 'name', 'slug', 'status', 'starts_at']),
        ]);
    }

    public function update(Request $request, Organizer $organizer, AuditLogger $auditLogger): JsonResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::in(['active', 'suspended'])],
            'commission_rate' => ['sometimes', 'numeric', 'between:0,100'],
            'tier' => ['sometimes', 'string', 'max:50'],
        ]);

        if ($data === []) {
            return response()->json(['message' => 'No organizer fields were provided.'], 422);
        }

        $user = $request->user();
        abort_unless($user instanceof User, 401);

        DB::transaction(function () use ($organizer, $data, $request, $user, $auditLogger): void {
            $before = $organizer->only(['status', 'commission_rate', 'tier']);
            $organizer->fill($data)->save();

            $auditLogger->record($request, $user, 'organizer.updated', $organizer, [
                'before' => $before,
                'after' => $organizer->only(['status', 'commission_rate', 'tier']),
            ]);
        });

        return response()->json(['data' => $this->payload($organizer->fresh()->load('user:id,name,email')->loadCount('events'))]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(Organizer $organizer): array
    {
        return [
            'id' => $organizer->id,
            'name' => $organizer->name,
            'slug' => $organizer->slug,
            'status' => $organizer->status,
            'commission_rate' => (float) $organizer->commission_rate,
            'tier' => $organizer->tier,
            'events_count' => $organizer->events_count,
            'contact_email' => $organizer->contact_email,
            'contact_phone' => $organizer->contact_phone,
            'account' => $organizer->user ? [
                'id' => $organizer->user->id,
                'name' => $organizer->user->name,
                'email' => $organizer->user->email,
            ] : null,
        ];
    }
}
