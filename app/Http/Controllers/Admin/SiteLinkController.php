<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DataContoh;

class SiteLinkController extends Controller
{
    public function index()
    {
        return view('admin.site-link.index', [
            'links' => DataContoh::adminSiteLinks(),
        ]);
    }

    public function create()
    {
        return view('admin.site-link.create');
    }

    public function edit(int $id)
    {
        $link = DataContoh::findSiteLink($id);

        abort_if($link === null, 404);

        return view('admin.site-link.edit', [
            'link' => $link,
        ]);
    }
}
