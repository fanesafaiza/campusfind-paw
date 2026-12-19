<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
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

        $categories = Category::orderBy('name')->get();
        $claims = Claim::with(['item', 'user'])->latest()->get();
        $lostAnnouncements = Item::with(['category', 'user'])
            ->where('type', 'hilang')
            ->where('status', 'open')
            ->latest()
            ->get();

        return view('admin.dashboard', compact(
            'totalItems',
            'openItems',
            'pendingClaims',
            'totalCategories',
            'categories',
            'claims',
            'lostAnnouncements'
        ));
    }

    public function itemsData(Request $request)
    {
        $items = Item::with(['category', 'user'])->select('items.*');

        if ($request->filled('type')) {
            $items->where('type', $request->type);
        }
        if ($request->filled('category_id')) {
            $items->where('category_id', $request->category_id);
        }
        if ($request->filled('status')) {
            $items->where('status', $request->status);
        }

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
