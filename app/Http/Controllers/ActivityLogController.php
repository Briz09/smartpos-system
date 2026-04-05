<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $userId = $request->user_id;
        $module = $request->module;
        $action = $request->action;
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        $logs = $this->filteredLogsQuery($request)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $users = User::orderBy('name')->get();

        $modules = ActivityLog::query()
            ->select('module')
            ->whereNotNull('module')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        $actions = ActivityLog::query()
            ->select('action')
            ->whereNotNull('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('activity-logs.index', compact(
            'logs',
            'search',
            'userId',
            'module',
            'action',
            'dateFrom',
            'dateTo',
            'users',
            'modules',
            'actions'
        ));
    }

    public function exportCsv(Request $request)
{
    $logs = $this->filteredLogsQuery($request)
        ->latest()
        ->get();

    $filename = 'activity_logs_' . now()->format('Y_m_d_His') . '.csv';

    return response()->streamDownload(function () use ($logs) {

        $handle = fopen('php://output', 'w');

        // UTF-8 BOM (important for Excel)
        echo "\xEF\xBB\xBF";

        // Header row
        fputcsv($handle, [
            'Date',
            'User',
            'Module',
            'Action',
            'Description',
            'IP Address',
        ]);

        foreach ($logs as $log) {
            fputcsv($handle, [
                optional($log->created_at)->format('Y-m-d h:i A'),
                $log->user->name ?? 'System / Unknown',
                $log->module,
                $log->action,
                $log->description,
                $log->ip_address,
            ]);
        }

        fclose($handle);

    }, $filename, [
        'Content-Type' => 'text/csv',
    ]);
}

    private function filteredLogsQuery(Request $request)
    {
        $search = $request->search;
        $userId = $request->user_id;
        $module = $request->module;
        $action = $request->action;
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        return ActivityLog::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhere('module', 'like', '%' . $search . '%')
                    ->orWhere('action', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('ip_address', 'like', '%' . $search . '%');
                });
            })
            ->when($userId, function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->when($module, function ($query) use ($module) {
                $query->where('module', $module);
            })
            ->when($action, function ($query) use ($action) {
                $query->where('action', $action);
            })
            ->when($dateFrom, function ($query) use ($dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($dateTo, function ($query) use ($dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            });
    }
}