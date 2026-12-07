<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Queue;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Mengelola antrean pelanggan, booking publik, display layar, dan stream SSE.
 */
class QueueController extends Controller
{
    public function bookingPage(): View
    {
        return view('antrean.booking');
    }

    public function displayPage(): View
    {
        return view('antrean.display');
    }

    public function index(Request $request): JsonResponse
    {
        $date = $request->query('date', now()->toDateString());
        $rows = DB::table('queue as q')
            ->leftJoin('barbers as b', 'q.barber_id', '=', 'b.id')
            ->leftJoin('services as s', 'q.service_id', '=', 's.id')
            ->whereDate('q.created_at', $date)
            ->select('q.*', 'b.name as barber_name', 's.name as service_name', 's.price as service_price')
            ->orderBy('q.queue_number')
            ->get();

        $stats = $this->computeStats($rows);

        return $this->apiResponse(true, 'Data antrean berhasil dimuat.', [
            'queue' => $rows,
            'stats' => $stats,
            'next_number' => $rows->count() + 1,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $custName = trim((string) $request->input('customer_name', 'Pelanggan')) ?: 'Pelanggan';
        $barberId = $request->filled('barber_id') ? (int) $request->input('barber_id') : null;
        $serviceId = $request->filled('service_id') ? (int) $request->input('service_id') : null;
        $serviceNote = trim((string) $request->input('service_note', ''));

        if ($serviceNote === '' && $serviceId) {
            $serviceNote = (string) (Service::where('id', $serviceId)->value('name') ?? '');
        }

        $today = now()->toDateString();
        $queueNum = Queue::whereDate('created_at', $today)->count() + 1;

        $queue = Queue::create([
            'queue_number' => $queueNum,
            'customer_name' => $custName,
            'barber_id' => $barberId,
            'service_id' => $serviceId,
            'service_note' => $serviceNote,
            'status' => 'waiting',
            'call_event_id' => 0,
        ]);

        return $this->apiResponse(true, 'Antrean berhasil ditambahkan.', [
            'id' => $queue->id,
            'queue_number' => $queueNum,
            'customer_name' => $custName,
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $id = (int) $request->input('id', 0);
        $status = (string) $request->input('status', '');

        if (!$id) {
            return $this->apiResponse(false, 'ID antrean tidak valid.', null, 400);
        }
        if (!in_array($status, ['waiting', 'serving', 'done', 'skipped'], true)) {
            return $this->apiResponse(false, 'Status tidak valid.', null, 400);
        }

        $queue = Queue::find($id);
        if (!$queue) {
            return $this->apiResponse(false, 'Antrean tidak ditemukan.', null, 404);
        }

        if ($status === 'serving') {
            $nextCallId = ((int) Queue::whereDate('created_at', now()->toDateString())->max('call_event_id')) + 1;
            $queue->update([
                'status' => $status,
                'call_event_id' => $nextCallId,
            ]);
        } else {
            $queue->update(['status' => $status]);
        }

        return $this->apiResponse(true, 'Status antrean diperbarui.');
    }

    public function destroy(Request $request): JsonResponse
    {
        $id = (int) ($request->input('id') ?? $request->query('id', 0));
        if (!$id) {
            return $this->apiResponse(false, 'ID tidak valid.', null, 400);
        }

        Queue::where('id', $id)->delete();

        return $this->apiResponse(true, 'Antrean berhasil dihapus.');
    }

    public function publicList(): JsonResponse
    {
        $rows = $this->todayPublicQueue();

        return $this->apiResponse(true, 'OK', [
            'queue' => $rows,
            'stats' => $this->computeStats($rows),
        ]);
    }

    public function bookingGet(Request $request): JsonResponse
    {
        if ($request->query('action') === 'status' && $request->filled('queue_id')) {
            $qid = (int) $request->query('queue_id');
            $myQueue = DB::table('queue as q')
                ->leftJoin('barbers as b', 'q.barber_id', '=', 'b.id')
                ->leftJoin('services as s', 'q.service_id', '=', 's.id')
                ->where('q.id', $qid)
                ->select('q.id', 'q.queue_number', 'q.customer_name', 'q.status', 'q.call_event_id', 'q.created_at', 'b.name as barber_name', 's.name as service_name')
                ->first();

            if (!$myQueue) {
                return $this->apiResponse(false, 'Data antrian tidak ditemukan.', null, 404);
            }

            $today = now()->toDateString();
            $ahead = Queue::whereDate('created_at', $today)
                ->where('status', 'waiting')
                ->where('queue_number', '<', $myQueue->queue_number)
                ->count();

            $serving = DB::table('queue as q')
                ->leftJoin('barbers as b', 'q.barber_id', '=', 'b.id')
                ->whereDate('q.created_at', $today)
                ->where('q.status', 'serving')
                ->select('q.queue_number', 'q.customer_name', 'b.name as barber_name')
                ->orderBy('q.queue_number')
                ->get();

            return $this->apiResponse(true, 'OK', [
                'my_queue' => $myQueue,
                'ahead' => $ahead,
                'serving' => $serving,
            ]);
        }

        $services = Service::where('is_active', 1)->select('id', 'name', 'price')->orderBy('name')->get();
        $barbers = Barber::where('status', 'active')->select('id', 'name')->orderBy('name')->get();
        $stats = $this->computeStats($this->todayPublicQueue());

        return $this->apiResponse(true, 'OK', [
            'services' => $services,
            'barbers' => $barbers,
            'stats' => $stats,
        ]);
    }

    public function bookingStore(Request $request): JsonResponse
    {
        $custName = trim((string) $request->input('customer_name', ''));
        $barberId = $request->filled('barber_id') ? (int) $request->input('barber_id') : null;
        $serviceId = $request->filled('service_id') ? (int) $request->input('service_id') : null;
        $serviceNote = trim((string) $request->input('service_note', ''));

        if ($custName === '') {
            return $this->apiResponse(false, 'Nama pelanggan wajib diisi.', null, 422);
        }

        if ($barberId && !Barber::where('id', $barberId)->where('status', 'active')->exists()) {
            return $this->apiResponse(false, 'Kapster tidak ditemukan atau tidak aktif.', null, 422);
        }

        if ($serviceId) {
            $svc = Service::where('id', $serviceId)->where('is_active', 1)->first();
            if (!$svc) {
                return $this->apiResponse(false, 'Layanan tidak ditemukan.', null, 422);
            }
            if ($serviceNote === '') {
                $serviceNote = $svc->name;
            }
        }

        $today = now()->toDateString();
        $queueNum = Queue::whereDate('created_at', $today)->count() + 1;

        $queue = Queue::create([
            'queue_number' => $queueNum,
            'customer_name' => $custName,
            'barber_id' => $barberId,
            'service_id' => $serviceId,
            'service_note' => $serviceNote,
            'status' => 'waiting',
            'call_event_id' => 0,
        ]);

        $ahead = Queue::whereDate('created_at', $today)
            ->where('status', 'waiting')
            ->where('queue_number', '<', $queueNum)
            ->count();

        return $this->apiResponse(true, 'Antrian berhasil didaftarkan!', [
            'id' => $queue->id,
            'queue_number' => $queueNum,
            'customer_name' => $custName,
            'ahead' => $ahead,
            'service_note' => $serviceNote,
        ], 201);
    }

    public function events(Request $request): StreamedResponse
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $clientLastCallId = $request->query('last_call_id');

        return response()->stream(function () use ($clientLastCallId) {
            if (ob_get_level()) {
                ob_end_clean();
            }

            $sendSSE = static function (string $event, array $data): void {
                echo "event: {$event}\n";
                echo 'data: ' . json_encode($data) . "\n\n";
                @flush();
            };

            $today = now()->toDateString();
            $lastCallId = $clientLastCallId !== null
                ? (int) $clientLastCallId
                : (int) Queue::whereDate('created_at', $today)->max('call_event_id');
            $sendSSE('connected', ['status' => 'ok', 'ts' => time()]);

            $lastHash = '';
            // php artisan serve (cli-server) di Windows berjalan single-thread;
            // kirim snapshot lalu tutup agar tidak memblokir request POST/GET lain.
            $isCliServer = PHP_SAPI === 'cli-server';
            $maxLoops = $isCliServer ? 1 : 600;
            $loop = 0;

            while (!connection_aborted() && $loop < $maxLoops) {
                $loop++;
                try {
                    $queue = $this->todayPublicQueue();
                    $hash = md5(json_encode($queue->map(fn ($r) => [$r->id, $r->status, $r->call_event_id, $r->updated_at])));

                    $maxCallId = 0;
                    $calledItem = null;
                    foreach ($queue as $item) {
                        if ((int) $item->call_event_id > $maxCallId) {
                            $maxCallId = (int) $item->call_event_id;
                            $calledItem = $item;
                        }
                    }

                    if ($hash !== $lastHash) {
                        $lastHash = $hash;
                        $sendSSE('queue_update', [
                            'queue' => $queue,
                            'stats' => $this->computeStats($queue),
                            'ts' => time(),
                        ]);
                    }

                    if ($maxCallId > $lastCallId && $calledItem) {
                        $lastCallId = $maxCallId;
                        $sendSSE('queue_called', [
                            'queue_number' => $calledItem->queue_number,
                            'customer_name' => $calledItem->customer_name,
                            'barber_name' => $calledItem->barber_name ?? 'Kapster',
                            'service_name' => $calledItem->service_name ?? '',
                            'call_event_id' => $maxCallId,
                            'ts' => time(),
                        ]);
                    }
                } catch (\Throwable $e) {
                    $sendSSE('error', ['message' => $e->getMessage()]);
                    break;
                }

                if ($isCliServer) {
                    break;
                }
                sleep(1);
            }

            $sendSSE('close', ['reason' => $isCliServer ? 'cli-server-snapshot' : 'timeout']);
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    private function todayPublicQueue()
    {
        return DB::table('queue as q')
            ->leftJoin('barbers as b', 'q.barber_id', '=', 'b.id')
            ->leftJoin('services as s', 'q.service_id', '=', 's.id')
            ->whereDate('q.created_at', now()->toDateString())
            ->select('q.id', 'q.queue_number', 'q.customer_name', 'q.status', 'q.call_event_id', 'q.updated_at', 'b.name as barber_name', 's.name as service_name')
            ->orderBy('q.queue_number')
            ->get();
    }

    private function computeStats($rows): array
    {
        return [
            'waiting' => $rows->where('status', 'waiting')->count(),
            'serving' => $rows->where('status', 'serving')->count(),
            'done' => $rows->where('status', 'done')->count(),
            'skipped' => $rows->where('status', 'skipped')->count(),
        ];
    }
}
