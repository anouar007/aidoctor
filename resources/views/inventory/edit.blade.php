@extends('layouts.app')

@section('title', 'Edit Inventory Item')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Item: {{ $inventoryItem->name }}</h1>
    <a href="{{ route('inventory.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-times fa-sm text-white-50"></i> Cancel
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Item Details</h6>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0 pl-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <form action="{{ route('inventory.update', $inventoryItem) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Item Name <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="name" class="form-control" value="{{ old('name', $inventoryItem->name) }}" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Type <span class="text-danger">*</span></label>
                        <div class="col-sm-4">
                            <select name="type" class="form-control" required>
                                <option value="medicine" {{ old('type', $inventoryItem->type) == 'medicine' ? 'selected' : '' }}>Medicine / Drug</option>
                                <option value="consumable" {{ old('type', $inventoryItem->type) == 'consumable' ? 'selected' : '' }}>Clinic Consumable</option>
                            </select>
                        </div>
                        <label class="col-sm-1 col-form-label font-weight-bold text-gray-800 text-right">SKU</label>
                        <div class="col-sm-4">
                            <input type="text" name="sku" class="form-control" value="{{ old('sku', $inventoryItem->sku) }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Stock Qty <span class="text-danger">*</span></label>
                        <div class="col-sm-4">
                            <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $inventoryItem->quantity) }}" min="0" required>
                        </div>
                        <label class="col-sm-2 col-form-label font-weight-bold text-gray-800 text-right">Unit <span class="text-danger">*</span></label>
                        <div class="col-sm-3">
                            <input type="text" name="unit" class="form-control" value="{{ old('unit', $inventoryItem->unit) }}" placeholder="pcs, boxes, mg, ml" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Min. Alert Level <span class="text-danger">*</span></label>
                        <div class="col-sm-4">
                            <input type="number" name="minimum_stock_level" class="form-control" value="{{ old('minimum_stock_level', $inventoryItem->minimum_stock_level) }}" min="0" required>
                        </div>
                        <label class="col-sm-2 col-form-label font-weight-bold text-gray-800 text-right">Price ($)</label>
                        <div class="col-sm-3">
                            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $inventoryItem->price) }}" min="0">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Description / Notes</label>
                        <div class="col-sm-9">
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $inventoryItem->description) }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-0 mt-4">
                        <div class="col-sm-9 offset-sm-3 text-right">
                            <button type="submit" class="btn btn-warning px-4 py-2 shadow-sm">
                                <i class="fas fa-save mr-1"></i> Update Item
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection
