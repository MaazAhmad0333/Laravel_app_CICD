<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/db', function () {
    try {
        $dbName = DB::connection()->getDatabaseName();
        $host = config('database.connections.mysql.host');
        $tasks = DB::table('tasks')->get();

        $html = "<h2>Connected to Remote DB: {$dbName} (Host: {$host})</h2>";
        $html .= "<table border='1' cellpadding='8' cellspacing='0'>";
        $html .= "<tr><th>ID</th><th>Title</th><th>Status</th><th>Created At</th></tr>";

        foreach ($tasks as $task) {
            $html .= "<tr>
                        <td>{$task->id}</td>
                        <td>{$task->title}</td>
                        <td>{$task->status}</td>
                        <td>{$task->created_at}</td>
                      </tr>";
        }

        $html .= "</table>";
        return $html;
    } catch (\Exception $e) {
        return "Database connection failed: " . $e->getMessage();
    }
});

Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        return response()->json([
            'status' => 'ok',
            'database' => 'connected',
            'timestamp' => now()->toIso8601String(),
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'database' => 'disconnected',
            'message' => $e->getMessage(),
        ], 500);
    }
});
