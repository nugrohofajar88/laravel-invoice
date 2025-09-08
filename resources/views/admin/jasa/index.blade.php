@extends('layouts/app')

@section('content')
<style type="text/css">
 .no{
    text-align: center;
    width: 2%;
  }
  .type{
    vertical-align: middle;
    width: 10%; 
  }
  .machine{
    vertical-align: middle;
    width: 10%; 
  } 
  .size{
    vertical-align: middle;
    width: 10%; 
  } 
  .pricefull{
    vertical-align: middle;
    width: 48%; 
  } 
  .price{
    vertical-align: middle;
    width: 12%; 
  } 
  .discount{
    vertical-align: middle;
    width: 12%; 
  } 
  .tools{
    width: 8%;
  }   
</style>

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ $title }}</h1>    

<div class="card shadow mb-4">
    @if ($allowed['create'])
        <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between ">
            <div class="mb-1 mr-2">
                <a href="{{ route('serviceCreate') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus mr-2"></i> Tambah Data
                </a>
            </div>
        </div>
    @endif
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm" id="dataTableJasa" width="100%" cellspacing="0">
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th class="no no-sort">No</th>
                        <th class="machine">Mesin</th>
                        <th class="type">Jenis Plat</th>
                        <th class="size">Size (mm)</th>
                        <th class="price">Easy</th>
                        <th class="price">Medium</th>
                        <th class="price">Diff</th>
                        <th class="price">Per Minute</th>
                        <th class="discount">Disc.(%)</th>
                        <th class="tools"></th>
                    </tr>
                </thead>
                <tfoot>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Mesin</th>
                        <th>Jenis Plat</th>
                        <th>Size (mm)</th>
                        <th>Easy</th>
                        <th>Medium</th>
                        <th>Diff</th>
                        <th>Per Minute</th>
                        <th>Disc.(%)</th>
                        <th></th>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach($services as $service)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $service->name_machine }}</td>
                            <td>{{ $service->name_plat }}</td>
                            <td class="text-center">{{ $service->size  }}</td>
                            <td class="text-right">{{ format_money($service->easy) }}</td>
                            <td class="text-right">{{ format_money($service->medium) }}</td>
                            <td class="text-right">{{ format_money($service->difficult) }}</td>
                            <td class="text-right">{{ format_money($service->per_minute) }}</td>
                            <td class="text-center">{{ $service->discount  }}</td>
                            <td class="text-center">
                                @if ($allowed['update'])
                                    <a href="{{ route('serviceEdit', $service->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>    
                                @endif

                                @if ($allowed['delete'])
                                    <button class="btn btn-sm btn-danger" onclick="deleteJasa({{ $service->id }})"><i class="fas fa-trash"></i></button>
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
        $('#dataTableJasa').DataTable({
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

    function deleteJasa(id) {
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
                    url: "{{ route('serviceDestroy', ':id') }}".replace(':id', id),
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