@extends('layouts.app', ['title' => __('Parking Space Details')], ['activePage' => 'parking-space-details'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => "Parking Space Details",
    'description' => '',
    'icon' => 'fas fa-home',
    'breadcrumb' => [['text' => 'Parking Space Details']]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="shadow card">
                <div class="border-0 card-header">
                    <div class="row align-items-center">
                        <div class="text-right col-12">
                            <a href="{{ route('parking-space-details.create') }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Add Parking Space Detail
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="p-3">
                        <form action="{{ route('parking-space-details.index') }}" method="GET" class="form-inline">
                            <div class="form-group mr-2">
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search Name">
                            </div>

                            <div class="form-group mr-2">
                                <select name="space_id" class="form-control">
                                    <option value="">All Parking Spaces</option>
                                    @foreach ($allParkingSpaces as $space)
                                        <option value="{{ $space->id }}" {{ request('space_id') == $space->id ? 'selected' : '' }}>
                                            {{ $space->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary mr-2">Filter</button>
                            <a href="{{ route('parking-space-details.index') }}" class="btn btn-secondary">Reset</a>
                        </form>
                    </div>
                </div>

                <div class="col-12">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Parking Space</th>
                                <th scope="col">Name</th>
                                <th scope="col">Owner</th>
                                <th scope="col">Space IP</th>
                                <th scope="col">Max Slots</th>
                                <th scope="col">Available Slots</th>
                                <th scope="col">Used Slots</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($parkingSpaces as $index => $space)
                                <tr>
                                    <td>{{ $parkingSpaces->firstItem() + $index }}</td>
                                    <td>{{ $space->parkingSpace->title ?? 'N/A' }}</td>
                                    <td>{{ $space->name }}</td> <!-- Added Name Column -->
                                    <td>{{ $space->parkingSpace->ParkingOwner->name ?? 'N/A' }}</td>
                                    <td>{{ $space->space_ip }}</td>
                                    <td>{{ $space->max_slots }}</td>
                                    <td>{{ $space->available_slots }}</td>
                                    <td>
                                    <span class="badge badge-danger">
                                            {{ $space->max_slots - $space->available_slots }} Used
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $space->status ? 'success' : 'danger' }}">
                                            {{ $space->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('parking-space-details.edit', $space->id) }}" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('parking-space-details.destroy', $space->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger delete-btn" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i> Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @if($parkingSpaces->isEmpty())
                                <tr>
                                    <td colspan="8" class="text-center text-muted">No Parking Space Details Found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    <div class="card-footer py-4">
                        {{ $parkingSpaces->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert Delete Confirmation -->
@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".delete-btn").forEach(button => {
            button.addEventListener("click", function() {
                let id = this.getAttribute("data-id");
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById("delete-form-" + id).submit();
                    }
                });
            });
        });
    });
</script>
@endsection

@endsection
