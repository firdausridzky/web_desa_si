<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class AkunController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $surats = $user->surats()
            ->latest()->get();

        $pengaduans = $user->pengaduans()
            ->latest()->get();

        return view('akun.index', compact(
            'surats',
            'pengaduans',
        ));
    }
}
