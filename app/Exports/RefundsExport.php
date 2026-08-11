<?php

namespace App\Exports;

use App\Models\Payment;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class RefundsExport implements FromView
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function view(): View
    {
        $query = Payment::where('refund_status', 'processed');

        if (isset($this->filters['date_from']) && isset($this->filters['date_to'])) {
            $query->whereBetween('refunded_at', [$this->filters['date_from'], $this->filters['date_to']]);
        }

        return view('exports.refunds', ['payments' => $query->get()]);
    }
}
