<?php

namespace App\Exports;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class CollectionReportExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Transaction::with(['user', 'parkingSpace', 'vehicleType']);

        if ($this->request->start_date && $this->request->end_date) {
            $query->whereBetween('transaction_date', [
                Carbon::parse($this->request->start_date),
                Carbon::parse($this->request->end_date)
            ]);
        } elseif ($this->request->start_date) {
            $query->whereDate('transaction_date', '>=', Carbon::parse($this->request->start_date));
        } elseif ($this->request->end_date) {
            $query->whereDate('transaction_date', '<=', Carbon::parse($this->request->end_date));
        }

        if ($this->request->parking_space_id) {
            $query->where('parking_space_id', $this->request->parking_space_id);
        }

        if ($this->request->user_id) {
            $query->where('user_id', $this->request->user_id);
        }

        if ($this->request->vehicle_id) {
            $query->where('vehicle_id', $this->request->vehicle_id);
        }

        return $query->latest()->get()->map(function ($tx) {
            return [
                $tx->vehicle_number,
                $tx->vehicleType->title ?? '',
                $tx->parkingSpace->title ?? '',
                $tx->user->name ?? '',
                $tx->transaction_date,
                $tx->in_time,
                $tx->out_time,
                number_format($tx->actual_amount, 2),
                number_format($tx->collected_amount, 2),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Vehicle Number',
            'Vehicle Type',
            'Parking Space',
            'User',
            'Transaction Date',
            'In Time',
            'Out Time',
            'Actual Amount',
            'Collected Amount',
        ];
    }
}
