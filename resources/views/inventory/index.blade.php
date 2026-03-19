@extends('layouts.app')

@section('title', 'Inventory Management')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Clinic Inventory</h1>
    <a href="{{ route('inventory.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Add Item
    </a>
</div>

@if($lowStockCount > 0)
    <div class="alert alert-warning border-left-warning shadow h-100 py-2 mb-4 d-flex align-items-center" role="alert">
        <div class="mr-3">
            <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
        </div>
        <div>
            <strong class="font-weight-bold">Low Stock Alert:</strong> You have {{ $lowStockCount }} item(s) running at or below the minimum stock level.
        </div>
    </div>
@endif

<style>
.stock-bar-wrap { margin-top: 4px; }
.stock-bar { height: 5px; border-radius: 3px; }
.zero-row td { background: rgba(239,68,68,0.04) !important; }
</style>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Inventory Items</h6>
        
        <!-- Topbar Search -->
        <form method="GET" action="{{ route('inventory.index') }}" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
            <div class="input-group">
                <input type="text" name="search" class="form-control bg-light border-0 small" placeholder="Search item name or SKU..." value="{{ $search }}" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                    @if($search)
                        <a href="{{ route('inventory.index') }}" class="btn btn-secondary" title="Clear Search">
                            <i class="fas fa-times fa-sm"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Stock</th>
                        <th>Unit Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        @php
                            $min = max(1, $item->minimum_stock_level ?? 10);
                            $cap = max($item->quantity, $min * 3);
                            $pct = min(100, round(($item->quantity / $cap) * 100));
                            $barColor = $item->quantity == 0 ? '#ef4444' : ($item->quantity <= $min ? '#f59e0b' : '#10b981');
                            $isZero = $item->quantity == 0;
                        @endphp
                        <tr class="{{ $isZero ? 'zero-row' : '' }}">
                            <td class="align-middle text-muted">{{ $item->sku ?: 'N/A' }}</td>
                            <td class="align-middle">
                                <strong class="text-gray-800">{{ $item->name }}</strong><br>
                                <span class="small text-muted">{{ \Illuminate\Support\Str::limit($item->description, 30) }}</span>
                            </td>
                            <td class="align-middle">
                                @if($item->type === 'medicine')
                                    <span class="badge badge-primary px-2 py-1"><i class="fas fa-pills mr-1"></i> Medicine</span>
                                @else
                                    <span class="badge badge-info px-2 py-1"><i class="fas fa-box-open mr-1"></i> Consumable</span>
                                @endif
                            </td>
                            <td class="align-middle">
                                <strong class="{{ $item->quantity <= $item->minimum_stock_level ? 'text-danger' : 'text-gray-800' }}">
                                    {{ $item->quantity }} {{ $item->unit }}
                                </strong>
                                <div class="stock-bar-wrap">
                                    <div class="stock-bar" style="background:#e2e8f0; width:100%;">
                                        <div class="stock-bar" style="width:{{ $pct }}%; background:{{ $barColor }};"></div>
                                    </div>
                                </div>
                                @if($item->quantity == 0)
                                    <span class="badge badge-danger" style="font-size:0.6rem;">OUT OF STOCK</span>
                                @elseif($item->quantity <= ($item->minimum_stock_level ?? 5))
                                    <span class="badge badge-warning" style="font-size:0.6rem;color:#fff;">LOW</span>
                                @endif
                            </td>
                            <td class="align-middle">
                                {{ $item->price ? '$' . number_format($item->price, 2) : '-' }}
                            </td>
                            <td class="align-middle">
                                <a href="{{ route('inventory.edit', $item) }}" class="btn btn-warning btn-circle btn-sm shadow-sm" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('inventory.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this inventory item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-circle btn-sm shadow-sm" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fas fa-box fa-3x mb-3 d-block text-gray-300"></i>
                                No inventory items found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $items->appends(['search' => $search])->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

@endsection
