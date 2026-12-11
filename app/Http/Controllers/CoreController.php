<?php

namespace App\Http\Controllers;

use App\Models\CoreShareddoc;

class CoreController extends Controller
{
    public function sharedDocs()
    {
        $docs = CoreShareddoc::query()
            ->orderByDesc('created')
            ->get();

        return view('core.shared_docs_list', [
            'docs' => $docs,
        ]);
    }

    public function manual()
    {
        return view('core.manual');
    }

    public function cookies()
    {
        return view('core.cookies');
    }
}