<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Yajra\DataTables\Facades\DataTables;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalItems = Item::count();
        $openItems = Item::where('status', 'open')->count();
        $pendingClaims = Claim::where('status', 'pending')->count();
        $totalCategories = Category::count();

        $claims = Claim::with(['item', 'user'])->latest()->get();

        return view('admin.dashboard', compact(
            'totalItems',
            'openItems',
            'pendingClaims',
            'totalCategories',
            'claims'
        ));
    }

    public function itemsData()
    {
        $items = Item::with(['category', 'user'])->select('items.*');

        return DataTables::of($items)
            ->addIndexColumn()
            ->addColumn('category_name', fn ($item) => $item->category->name ?? '-')
            ->addColumn('reporter_name', fn ($item) => $item->user->name ?? '-')
            ->editColumn('type', function ($item) {
                $badge = $item->type === 'hilang' ? 'bg-danger' : 'bg-success';
                return '<span class="badge ' . $badge . '">' . ucfirst($item->type) . '</span>';
            })
            ->editColumn('status', function ($item) {
                $badge = match ($item->status) {
                    'open' => 'bg-primary',
                    'claimed' => 'bg-warning text-dark',
                    default => 'bg-secondary',
                };
                return '<span class="badge ' . $badge . '">' . ucfirst($item->status) . '</span>';
            })
            ->rawColumns(['type', 'status'])
            ->make(true);
    }

    public function approveClaim(Claim $claim)
    {
        $claim->update([
            'status' => 'approved',
            'qr_token' => $claim->qr_token ?? 'CF-' . strtoupper(Str::random(10)),
        ]);

        $claim->item->update(['status' => 'claimed']);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Klaim berhasil disetujui dan QR Token telah dibuat!');
    }

    public function rejectClaim(Claim $claim)
    {
        $claim->update(['status' => 'rejected']);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Klaim berhasil ditolak.');
    }

    public function exportPdf(Claim $claim)
    {
        $claim->load(['item.category', 'user']);

        $token = $claim->qr_token ?? 'CF-PENDING-' . $claim->id;
        $qrCode = base64_encode(
            QrCode::format('svg')->size(140)->generate($token)
        );

        $pdf = Pdf::loadView('admin.claims.receipt_pdf', compact('claim', 'qrCode', 'token'));

        return $pdf->stream('bukti-serah-terima-' . $claim->id . '.pdf');
    }
}
