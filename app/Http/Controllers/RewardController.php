<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    public function mobile_rewards_index()
    {
        // Code pour afficher la liste des récompenses
        $rewards = Reward::where('etat', true)->paginate(15);
        return view('mobile/pages/rewards/index', compact('rewards'));
    }

    public function mobile_rewards_show($token)
    {
        // Code pour afficher les détails d'une récompense
        $reward = Reward::where('token', $token)->firstOrFail();
        return view('mobile/pages/rewards/show', compact('reward'));
    }

}
