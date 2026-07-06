<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ActionLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class ActionLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = ActionLog::query();

        $this->applyFilters($query, $request);

        $types = $query->distinct()->pluck('type');
        $services = $query->distinct()->pluck('service');
        $actions = $query->distinct()->pluck('action');
        $levels = $query->distinct()->pluck('level');
        $results = $query->distinct()->whereNotNull('result')->pluck('result');

        $logs = $query->paginate(20)->appends($request->query());

        return view('logs.index', compact('logs', 'types', 'services', 'actions', 'levels', 'results'));
    }

    private function applyFilters(Builder $query, Request $request): void
    {
        if ($search = $request->get('search'))
        {
            $searchFields = ['message', 'service_name', 'host', 'type', 'ip_address'];
            $query->whereAny($searchFields, 'LIKE', "%{$search}%");
        }

        $filters = ['type', 'action', 'service', 'result', 'level'];
        foreach ($filters as $filter)
        {
            if ($value = $request->get($filter))
            {
                $query->where($filter, $value);
            }
        }

        if ($from = $request->get('date_from'))
        {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->get('date_to'))
        {
            $query->whereDate('created_at', '<=', $to);
        }
    }
}
