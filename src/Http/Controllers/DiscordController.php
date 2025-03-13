<?php

namespace Dedesfr\DiscordLogger\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Spatie\DiscordAlerts\Facades\DiscordAlert;

class DiscordController extends Controller
{
    public function success(Request $request)
    {
        DiscordAlert::to('scheduler')->message("**{$request->cmd}** Command execution succeeded");
    }
    public function failed(Request $request)
    {
        DiscordAlert::to('scheduler')->message("**{$request->cmd}** Command execution failed");
    }
}
