@extends('layouts/app')

@section('content')
<style type="text/css">
    .no{
        text-align: center;
        width: 2%;
    }
    .nama{
        vertical-align: middle;
        text-align: left;
        width: 25%; 
    }
    .alamat{
        vertical-align: middle;
        text-align: left;
        width: 30%; 
    } 
    .telp{
        vertical-align: middle;
        text-align: left;
        width: 18%; 
    } 
    .sales{
        vertical-align: middle;
        text-align: left;
        width: 15%; 
    } 
    .tools{
        text-align: center;
        width: 10%;
    }   
</style>
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ $title }}</h1>    

<div class="card shadow mb-4">
    @if ($allowed['create'])
        <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between ">
            <div class="mb-1 mr-2">
                <a href="{{ route('customerCreate') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus mr-2"></i> Tambah Data
                </a>
            </div>
        </div>
    @endif
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm" id="dataTableCustomer" width="100%" cellspacing="0">
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th class="no no-sort">No</th>
                        <th class="nama">Nama</th>
                        <th class="alamat">Alamat</th>
                        <th class="telp">Telp</th>
                        <th class="sales">Nama Sales</th>
                        <th class="tools"></th>
                    </tr>
                </thead>
                <tfoot>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Telp</th>
                        <th>Nama Sales</th>
                        <th></th>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach($customers as $customer)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ Str::title($customer->name) }}</td>
                            <td>{{ $customer->address }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ Str::title($customer->sales->name ?? '-') }}</td>
                            <td class="text-center">
                                @if ($allowed['update'])
                                    <a href="{{ route('customerEdit', $customer->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>    
                                @endif
                                @if ($allowed['delete'])
                                    <button class="btn btn-sm btn-danger" onclick="deleteCustomer({{ $customer->id }})"><i class="fas fa-trash"></i></button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('script_footer')
<script>
    $(document).ready(function() {
        $('#dataTableCustomer').DataTable({
            "columnDefs": [
                { 
                    "orderable": false, 
                    "targets": 0, 
                    "searchable": false, 
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                 } // Disables sorting for columns with the class 'no-sort'
            ]
        });
    });

    function deleteCustomer(id) {
        Swal.fire({
            title: 'Hapus Data',
            text: "Apakah Anda yakin ingin menghapus data ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('customerDestroy', ':id') }}".replace(':id', id),
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire(
                            'Deleted!',
                            'Data telah dihapus.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire(
                            'Error!',
                            'Gagal menghapus data.',
                            'error'
                        );
                    }
                });
            }
        });
    }
</script>

    @session('success')
        <script>
            Swal.fire({
                title: "Sukses",
                text: "{{ session('success') }}",
                icon: "success"
            });
        </script>
    @endsession

    @session('error')
        <script>
            Swal.fire({
                title: "Gagal",
                text: "{{ session('error') }}",
                icon: "error"
            });
        </script>
    @endsession
@endsection