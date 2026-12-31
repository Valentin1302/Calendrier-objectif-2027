<?php

namespace App\Http\Controllers;

use App\Services\BackupService;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function index(): View
    {
        return view('backup.index');
    }

    public function store(BackupService $backups): BinaryFileResponse
    {
        return response()->download($backups->create())->deleteFileAfterSend();
    }
}
