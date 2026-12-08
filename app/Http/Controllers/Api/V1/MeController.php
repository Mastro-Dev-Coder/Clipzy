<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Support\Api\MobileResource;
use Illuminate\Http\Request;

class MeController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->loadCount(['followers', 'following', 'videos']);

        return response()->json([
            'data' => MobileResource::user($user, $user),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'website_url' => ['nullable', 'url', 'max:255'],
        ]);

        $request->user()->update($data);

        return response()->json([
            'data' => MobileResource::user($request->user()->fresh()->loadCount(['followers', 'following', 'videos']), $request->user()),
        ]);
    }
}
