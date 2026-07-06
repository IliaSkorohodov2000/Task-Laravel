<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ActionLogRequest;
use App\Models\ActionLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class ActionLogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = ActionLog::query();

        if ($request->filled('service'))
        {
            $query->whereLike('service', '%' . $request->service . '%');
        }

        if ($request->filled('service_name'))
        {
            $query->whereLike('service_name', '%' . $request->service_name . '%');
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20);

        return $this->success(data: $logs);
    }

    public function store(ActionLogRequest $request): JsonResponse
    {
        try
        {
            $validated = $request->validated();

            $actionLog = ActionLog::create($validated);

            Log::channel('action_log')->info('Action log created', $actionLog->toArray());

            return $this->success(message: 'Action log created', code: 201, data: $actionLog);

        } catch (\Throwable $e)
        {
            Log::channel('action_log')->error('Failed to create action log', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return $this->error(message: 'Failed to create action log', code: 500);
        }
    }

    protected function success(?string $message = null, int $code = 200, mixed $data = null): JsonResponse
    {
        return response()->json([
            'success' => true,
            'result' => $data,
            'message' => $message,
        ], $code);
    }

    protected function error(string $message, int $code = 400, mixed $data = null): JsonResponse
    {
        return response()->json([
            'success' => false,
            'result' => $data,
            'message' => $message,
        ], $code);
    }
}
