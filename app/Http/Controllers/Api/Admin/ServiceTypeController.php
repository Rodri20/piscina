<?php
namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceTypeRequest;
use App\Models\ServiceType;

class ServiceTypeController extends Controller
{
    public function index(){ return ServiceType::all(); }

    public function store(StoreServiceTypeRequest $r){
        $st = ServiceType::create($r->validated());
        return response()->json($st, 201);
    }

    public function show(ServiceType $service_type){ return $service_type; }

    public function update(StoreServiceTypeRequest $r, ServiceType $service_type){
        $service_type->update($r->validated());
        return response()->json($service_type);
    }

    public function destroy(ServiceType $service_type){
        $service_type->delete();
        return response()->json(null,204);
    }
}
