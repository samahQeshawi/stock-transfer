<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChangeStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|exists:stock_transfers,id',
            'status' => 'required|in:new,preparing,ready,shipping,received,completed,cancelled,returning',
        ];
    }
}