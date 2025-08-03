<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StockTransfer;
use Illuminate\Http\Request;
use App\Services\StockTransferService;
use App\Http\Requests\StoreStockTransferRequest;
use App\Http\Requests\ChangeStatusRequest;
use App\Http\Requests\CancelOrReturnRequest;

class StockTransferController extends Controller
{
    protected $service;

    public function __construct(StockTransferService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json(StockTransfer::with('products')->latest()->get());
    }

    public function store(StoreStockTransferRequest $request)
    {
        $transfer = $this->service->create($request->validated());
           return response()->json($transfer->load('products'), 201);
    }

    public function changeStatus(ChangeStatusRequest $request)
    {
        $transfer = StockTransfer::findOrFail($request->id);
        $this->service->changeStatus($transfer, $request->status);
        return response()->json(['message' => 'Status updated']);
    }

    public function infoDetails(Request $request)
    {
        $transfer = StockTransfer::with('products')->findOrFail($request->get('id'));
        return response()->json($transfer);
    }

    public function cancelOrReturn(CancelOrReturnRequest $request)
    {
        $transfer = StockTransfer::findOrFail($request->id);
        $this->service->cancelOrReturn($transfer, $request->action);
        return response()->json(['message' => 'Action applied']);
    }

    public function statusFilter(Request $request)
    {
        $status = $request->get('status');
        $transfers = StockTransfer::where('status', $status)->with('products')->get();
        return response()->json($transfers);
    }
}
