<?php

namespace App\Http\Controllers;

use App\Models\Legal;
use App\Models\Status;
use Illuminate\View\View;

class LegalController extends Controller
{
    public function index(): View
    {
        $documents = Legal::query()
            ->whereStatusSlug(Status::LEGAL_PUBLISHED)
            ->orderBy('name')
            ->get();

        return view('legal.index', ['documents' => $documents]);
    }

    public function show(Legal $legal): View
    {
        abort_unless($legal->hasStatusSlug(Status::LEGAL_PUBLISHED), 404);

        return view('legal.show', ['document' => $legal]);
    }
}
