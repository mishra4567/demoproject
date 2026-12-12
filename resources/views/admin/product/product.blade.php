@extends('admin.layout.layout')
@section('page_title', 'Product')
@section('product_select', 'active')
@section('container')
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            {{-- <h3 class="title-5 m-b-35">Product</h3>
            <a href="{{ route('product.manage') }}">
                <button type="button" class="btn btn-success ">Add Product</button>
            </a> --}}
            {{-- Trash Toggle --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="title-5 m-b-0">Product</h3>
                <a href="{{ route('product.manage') }}">
                    <button type="button" class="btn btn-success">
                        <i class="fa fa-plus me-1"></i> Add Product
                    </button>
                </a>
            </div>
            <div class="d-flex gap-2 mb-3">
                <button type="button" class="btn btn-secondary" id="trash_toggle_btn" onclick="toggleTrash()">
                    <i class="fa fa-trash me-1"></i> Show Deleted
                    @if ($deletedData->count() > 0)
                        <span class="badge bg-danger ms-1">{{ $deletedData->count() }}</span>
                    @endif
                </button>
            </div>
            {{-- Trash Toggle --}}
            <div class="row">
                <form action="{{ route('product.bulkAction') }}" method="POST">
                    @csrf
                    <input type="hidden" name="bulk_type" id="bulk_type" value="active">
                    {{-- Bulk Action --}}
                    <div class="mb-3 d-flex gap-2">
                        <select name="action" id="bulk_action" class="form-control w-auto">
                            <option value="">Bulk Action</option>
                            {{-- Active Section --}}
                            <option value="activate" class="active-option">Activate</option>
                            <option value="deactivate" class="active-option">Deactivate</option>
                            <option value="trash" class="active-option">Move to Trash</option>
                            {{-- Deleted Section --}}
                            <option value="restore" class="deleted-option d-none">Restore</option>
                            <option value="permanent_delete" class="deleted-option d-none">Delete</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Apply</button>
                    </div>
            </div>
            <div class="table-responsive table--no-card m-b-30">
                <table class="table table-borderless table-striped table-earning">
                    <thead>
                        <tr>
                            {{-- <th>date</th> --}}
                            <th>
                                <input type="checkbox" id="select_all">
                            </th>
                            <th>order ID</th>
                            <th>Added By</th>
                            <th>Product name</th>
                            <th>Product slug</th>
                            <th>Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Active Rows --}}
                        @forelse ($data as $list)
                            <tr class="active-row ">
                                {{-- <td>2025-01-15 14:32</td> --}}
                                <td>
                                    <input type="checkbox" name="ids[]" value="{{ $list->id }}" class="checkbox_ids">
                                </td>
                                <td>
                                    <a href="{{ route('product.productview', ['id' => $list->id]) }}"
                                        target="_blank">{{ $list->id }} <i class="fa-regular fa-eye"></i> </a>
                                    @if ($list->barcode)
                                        <code class="small text-muted">{{ $list->barcode }}</code>
                                    @else
                                        <span class="text-muted small">No Barcode</span>
                                    @endif
                                    <a {{-- onclick="downloadBarcode({{$list->id}})" --}} class="btn btn-success btn-sm">
                                        <i class="zmdi zmdi-download"></i>
                                    </a>
                                    {{-- <a href="{{ route('barcode.product.download', $list->id) }}"
                                                class="btn btn-sm btn-primary">
                                                Download
                                            </a> --}}
                                </td>
                                <td>
                                    <p class="small">By:- {{ $list->is_vendor }}</p>
                                    <p class="small">created By:- {{ $list->who_create }}</p>
                                    <p class="small">Edited By:- {{ $list->who_edited }}</p>
                                </td>
                                <td>{{ $list->name }}</td>
                                <td>{{ $list->slug }}</td>
                                {{-- <td><img src="{{ asset('storage/media/' . $list->file_name) }}" alt=""></td> --}}
                                {{-- ✅ Use stream route + partial --}}
                                <td>
                                    @if (filled($list->file_name))
                                        @include('admin.partials.media_preview', [
                                            'media' => $list,
                                            'size' => 'sm',
                                        ])
                                    @else
                                        <span class="text-muted small">No image</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('product.productview', ['id' => $list->id]) }}" target="_blank"
                                        class="btn btn-outline-{{ $list->is_publish == 1 ? 'info' : 'warning' }} btn-sm ">
                                        {{ $list->is_publish == 1 ? 'Publish' : 'Draft' }}
                                    </a>
                                    <a href="{{ route('product.status', $list->id) }}"
                                        class="btn btn-outline-{{ $list->status == 1 ? 'info' : 'warning' }} btn-sm ">
                                        {{ $list->status == 1 ? 'Active' : 'Deactive' }}
                                    </a>
                                    @if ($list->locked)
                                        <button type="button" class="btn btn-outline-secondary btn-sm" disabled>
                                            <i class="fa fa-lock"></i> Vendor Product
                                        </button>
                                    @else
                                        <a href="{{ route('product.manage', $list->id) }}"
                                            class="btn btn-outline-success btn-sm">
                                            <i class="fa fa-pencil"></i> Edit
                                        </a>
                                        <a href="{{ route('product.delete', $list->id) }}"
                                            class="btn btn-outline-danger btn-sm">
                                            <i class="fa fa-trash"></i> Delete
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr class="active-row">
                                <td colspan="6">
                                    @include('admin.partials.not_found', [
                                        'type' => 'product',
                                        'btnText' => 'Add Product',
                                        'btnUrl' => route('product.manage'),
                                    ])
                                </td>
                            </tr>
                        @endforelse
                        @foreach ($deletedData as $list)
                            <tr class="trash-row d-none" style="background: #fff3f3;">
                                <td>
                                    <input type="checkbox" name="ids[]" value="{{ $list->id }}" class="checkbox_ids">
                                </td>
                                <td>
                                    <a href="{{ route('product.productview', ['id' => $list->id]) }}"
                                        target="_blank">{{ $list->id }} <i class="fa-regular fa-eye"></i> </a>
                                    @if ($list->barcode)
                                        <code class="small text-muted">{{ $list->barcode }}</code>
                                    @else
                                        <span class="text-muted small">No Barcode</span>
                                    @endif
                                    <a {{-- onclick="downloadBarcode({{$list->id}})" --}} class="btn btn-success btn-sm">
                                        <i class="zmdi zmdi-download"></i>
                                    </a>
                                    {{-- <a href="{{ route('barcode.product.download', $list->id) }}"
                                                class="btn btn-sm btn-primary">
                                                Download
                                            </a> --}}
                                </td>
                                <td>{{ $list->name }}</td>
                                <td>{{ $list->slug }}</td>
                                <td>
                                    @if ($list->file_name)
                                        @include('admin.partials.media_preview', [
                                            'media' => $list,
                                            'size' => 'sm',
                                        ])
                                    @else
                                        <span class="text-muted small">No image</span>
                                    @endif
                                </td>
                                </td>
                                <td>
                                    <a href="{{ route('product.restore', $list->id) }}"
                                        onclick="return confirm('Restore {{ $list->name }}?')">
                                        <button type="button" class="btn btn-success btn-sm">
                                            <i class="fa fa-undo me-1"></i> Restore
                                        </button>
                                    </a>
                                    <a href="{{ route('product.permanent_delete', $list->id) }}"
                                        onclick="return confirm('Permanently delete? Cannot be undone.')">
                                        <button type="button" class="btn btn-danger btn-sm">
                                            <i class="fa fa-times me-1"></i> Remove
                                        </button>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            </form>
        </div>
        {{-- <div class="row">
                <div class="col-md-12">
                    <!-- DATA TABLE -->
                    <h3 class="title-5 m-b-35">Product</h3>
                    <div class="table-data__tool">
                        <div class="table-data__tool-left">
                            <div class="select-wrapper">
                                <select class="form-select form-select-lg" name="property">
                                    <option selected="selected">All Properties</option>
                                    <option value="option1">Option 1</option>
                                    <option value="option2">Option 2</option>
                                </select>

                            </div>
                            <div class="select-wrapper">
                                <select class="form-select form-select-lg" name="time">
                                    <option selected="selected">Today</option>
                                    <option value="">3 Days</option>
                                    <option value="">1 Week</option>
                                </select>

                            </div>
                            <button class="au-btn-filter">
                                <i class="zmdi zmdi-filter-list"></i>filters</button>
                        </div>
                        <div class="table-data__tool-right">
                            <button class="au-btn au-btn-icon au-btn--green au-btn--small">
                                <i class="zmdi zmdi-plus"></i>add item</button>
                            <div class="select-wrapper">
                                <select class="form-select form-select-lg" name="type">
                                    <option selected="selected">Export</option>
                                    <option value="option1">Option 1</option>
                                    <option value="option2">Option 2</option>
                                </select>

                            </div>
                        </div>
                    </div>
                    <div class="table-responsive table-responsive-data2">
                        <table class="table table-data2">
                            <thead>
                                <tr>
                                    <th>
                                        <label class="au-checkbox">
                                            <input type="checkbox">
                                            <span class="au-checkmark"></span>
                                        </label>
                                    </th>
                                    <th>name</th>
                                    <th>email</th>
                                    <th>description</th>
                                    <th>date</th>
                                    <th>status</th>
                                    <th>price</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="tr-shadow">
                                    <td>
                                        <label class="au-checkbox">
                                            <input type="checkbox">
                                            <span class="au-checkmark"></span>
                                        </label>
                                    </td>
                                    <td>Lori Lynch</td>
                                    <td>
                                        <span class="block-email">lori@example.com</span>
                                    </td>
                                    <td class="desc">Samsung Galaxy S25 Ultra</td>
                                    <td>2025-01-15 14:32</td>
                                    <td>
                                        <span class="status--process">Processed</span>
                                    </td>
                                    <td>$679.00</td>
                                    <td>
                                        <div class="table-data-feature">
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Send">
                                                <i class="zmdi zmdi-mail-send"></i>
                                            </button>
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Edit">
                                                <i class="zmdi zmdi-edit"></i>
                                            </button>
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Delete">
                                                <i class="zmdi zmdi-delete"></i>
                                            </button>
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="More">
                                                <i class="zmdi zmdi-more"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="spacer"></tr>
                                <tr class="tr-shadow">
                                    <td>
                                        <label class="au-checkbox">
                                            <input type="checkbox">
                                            <span class="au-checkmark"></span>
                                        </label>
                                    </td>
                                    <td>Lori Lynch</td>
                                    <td>
                                        <span class="block-email">john@example.com</span>
                                    </td>
                                    <td class="desc">iPhone 17 128GB Titanium</td>
                                    <td>2025-01-15 14:32</td>
                                    <td>
                                        <span class="status--process">Processed</span>
                                    </td>
                                    <td>$999.00</td>
                                    <td>
                                        <div class="table-data-feature">
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Send">
                                                <i class="zmdi zmdi-mail-send"></i>
                                            </button>
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Edit">
                                                <i class="zmdi zmdi-edit"></i>
                                            </button>
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Delete">
                                                <i class="zmdi zmdi-delete"></i>
                                            </button>
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="More">
                                                <i class="zmdi zmdi-more"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="spacer"></tr>
                                <tr class="tr-shadow">
                                    <td>
                                        <label class="au-checkbox">
                                            <input type="checkbox">
                                            <span class="au-checkmark"></span>
                                        </label>
                                    </td>
                                    <td>Lori Lynch</td>
                                    <td>
                                        <span class="block-email">lyn@example.com</span>
                                    </td>
                                    <td class="desc">iPhone 17 Pro Max 1TB Space Black</td>
                                    <td>2025-01-15 14:32</td>
                                    <td>
                                        <span class="status--denied">Denied</span>
                                    </td>
                                    <td>$1199.00</td>
                                    <td>
                                        <div class="table-data-feature">
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Send">
                                                <i class="zmdi zmdi-mail-send"></i>
                                            </button>
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Edit">
                                                <i class="zmdi zmdi-edit"></i>
                                            </button>
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Delete">
                                                <i class="zmdi zmdi-delete"></i>
                                            </button>
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="More">
                                                <i class="zmdi zmdi-more"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="spacer"></tr>
                                <tr class="tr-shadow">
                                    <td>
                                        <label class="au-checkbox">
                                            <input type="checkbox">
                                            <span class="au-checkmark"></span>
                                        </label>
                                    </td>
                                    <td>Lori Lynch</td>
                                    <td>
                                        <span class="block-email">doe@example.com</span>
                                    </td>
                                    <td class="desc">Camera C430W 4k</td>
                                    <td>2025-01-15 14:32</td>
                                    <td>
                                        <span class="status--process">Processed</span>
                                    </td>
                                    <td>$699.00</td>
                                    <td>
                                        <div class="table-data-feature">
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Send">
                                                <i class="zmdi zmdi-mail-send"></i>
                                            </button>
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Edit">
                                                <i class="zmdi zmdi-edit"></i>
                                            </button>
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Delete">
                                                <i class="zmdi zmdi-delete"></i>
                                            </button>
                                            <button class="item" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="More">
                                                <i class="zmdi zmdi-more"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- END DATA TABLE -->
                </div>
            </div> --}}
    </div>
    </div>
@endsection
