<?php

namespace App\Http\Controllers;


use App\Models\Audit;
use App\filters\AuditFilter;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(AuditFilter $filter)
    {
        return api()
                ->data('audits' , Audit::filter($filter)->with(['user'])->paginate(request('size') ?? 30 ))
            ->build();
    }
}
