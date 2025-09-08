@extends('layouts/app')

@section('content')
<style type="text/css">
    
    .no{
        width: 2%;
    }
    .type{
        vertical-align: middle;
        width: 15%; 
    } 
    .typefull{
        vertical-align: middle;
        width: 30%; 
    } 
    .size{
        vertical-align: middle;
        width: 10%; 
    } 
    .price{
        vertical-align: middle;
        width: 13%; 
    } 
    .discount{
        vertical-align: middle;
        width: 10%; 
    } 
    .office{
        vertical-align: middle;
        width: 18%; 
    } 
    .endprice{
        vertical-align: middle;
        width: 12%; 
    }
    .tools{
        width: 10%;
    }   
    
</style>
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ $title }}</h1>    

<div class="card shadow mb-4">
    @if ($allowed['create'])
    <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between ">
        <div class="mb-1 mr-2">
            <a onclick="addPurchase()" target="_self" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-2"></i> Tambah Data
            </a>
        </div>
    </div>
    @endif
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm" id="dataTablePlat" width="100%" cellspacing="0">
                @if (is_center_admin() || is_admin())
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th class="no no-sort">No</th>
                        <th class="type">Jenis</th>
                        <th class="size">Size (mm)</th>
                        <th class="qty">Qty</th>
                        <th class="price">Harga (Rp)</th>
                        <th class="discount">Disc. (%)</th>
                        <th class="endprice">Net (Rp)</th>
                        <th class="office">Kantor</th>
                        <th class="tools"></th>
                    </tr>
                </thead>
                <tfoot>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Jenis</th>
                        <th>Size (mm)</th>
                        <th>Qty</th>
                        <th>Harga (Rp)</th>
                        <th>Disc. (%)</th>
                        <th>Net (Rp)</th>
                        <th>Kantor</th>
                        <th></th>
                    </tr>
                </tfoot>
                @else
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th class="no no-sort">No</th>
                        <th class="typefull">Jenis</th>
                        <th class="size">Size (mm)</th>
                        <th class="qty">Qty</th>
                        <th class="price">Harga (Rp)</th>
                        <th class="discount">Disc. (%)</th>
                        <th class="endprice">Net (Rp)</th>
                        <th class="tools"></th>
                    </tr>
                </thead>
                <tfoot>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Jenis</th>
                        <th>Size (mm)</th>
                        <th>Qty</th>
                        <th>Harga (Rp)</th>
                        <th>Disc. (%)</th>
                        <th>Net (Rp)</th>
                        <th></th>
                    </tr>
                </tfoot>
                @endif
                <tbody>
                    @foreach($plats as $plat)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ Str::title($plat->name_plat) }}</td>
                            <td class="text-center">{{ $plat->size }}</td>
                            <td class="text-center">{{ $plat->qty  }}</td>
                            <td class="text-right">{{ format_money($plat->price) }}</td>
                            <td class="text-center">{{ $plat->discount  }}</td>
                            <td class="text-right">{{ format_money($plat->price_end) }}</td>
                            @if (is_center_admin() || is_admin())
                            <td>{{ Str::title($plat->office->name) }}</td>
                            @endif
                            <td class="text-center">
                                @if ($allowed['update'])
                                    <a href="{{ route('platEdit', $plat->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                @endif
                                @if ($allowed['delete'])
                                    <button class="btn btn-sm btn-danger" onclick="deletePlat({{ $plat->id }})"><i class="fas fa-trash"></i></button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="purchase" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content"> 
        <div class="modal-header">
            <h4 class="modal-title">Tambah Pembelian Plat</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form id="fr_purchase" name="fr_purchase">
            <div class="form-group">
                <label for="id_office">Kantor Cabang:</label>
                <input type="hidden" id="header_id_office" value="{{ $id_office }}">
                <select id="id_office" name="id_office" class="custom-select" onchange="searchPlat()">
                    @foreach ($offices as $row)
                        <option value="{{ $row->id }}">{{ Str::title($row->name) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="id_plat">Jenis Plat:</label>
                <select id="id_plat" name="id_plat" class="custom-select" onchange="searchPlat()">
                @foreach ($plat_types as $row)
                    <option value="{{ $row->id }}">{{ Str::title($row->name) }}</option>
                @endforeach
                </select>
            </div>
            <div class="form-group row">
                <div class="col-sm-2">
                <label for="size" class="col-form-label">Size:</label>
                <select id="size" name="size" class="custom-select" onchange="searchPlat()">
                    @foreach ($plat_sizes as $row)
                        <option value="{{ $row->size }}">{{ $row->size }}</option>
                    @endforeach
                </select>
                </div>
                <div class="col-sm-2">
                <label for="qty" class="col-form-label">Qty:</label>
                <select id="qty" name="qty" class="custom-select">
                    @for ($i = 1; $i < 100; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
                </div>
                <div class="col-sm-4">
                <label for="size" class="col-form-label">Harga Beli:</label>
                <input type="text" class="form-control right-text money" id="price_purchase" name="price_purchase" placeholder="rupiah">
                </div>
                <div class="col-sm-4">
                <label for="qty" class="col-form-label">Harga Jual:</label>
                <input type="text" class="form-control right-text money" id="price_sale" name="price_sale" placeholder="rupiah">
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                <small>
                    <strong>Catatan:</strong>
                    <br>Harga jual yang <strong>sudah terisi</strong> menunjukkan harga jual plat <strong>saat ini</strong>.
                </small>
                </div>
            </div>
            
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
            <button type="button" onclick="savePurchase(this)" class="btn btn-primary">Ya</button>
        </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
@endsection

@section('script_footer')
<script>
    $(document).ready(function() {
        $('#dataTablePlat').DataTable({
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

        $('.money').mask('000.000.000', {reverse: true});
    });

    function searchPlat(){
		var id_office = $("#id_office").val();
		var id_plat = $("#id_plat").val();
		var size = $("#size").val();

		if(id_office.length > 0 && id_plat.length > 0 && size.length > 0){
            $.ajax({
                url: "{{ route('get_registered_plat') }}", 
                type: "get",
                dataType: "json",
                data: {
                    id_office : id_office,
                    id_plat : id_plat,
                    size : size,
                },
                success: function(response){
                    if(response.status == "success"){
                        if(response.price != null){
                            $("#price_sale").val(response.price);
                        }
                        else {
                            $("#price_sale").val("");
                        }
                    }
                    else{
                        $("#price_sale").val("");
                    }
                }
            });
		}
	}

    function addPurchase(){
        if ("{{ !is_admin() && !is_center_admin() }}") {
            $("#header_id_office").val("{{ session('userdata')['id_office'] }}");
        }
        else{
            $("#header_id_office").val("");
        }

        var id_office = $("#header_id_office").val();
		$("#id_office > option").each(function() {
            if(id_office != "" && this.value != id_office){
                $(this).remove();
            }
		});
        $("#id_office").val({{ auth()->user()->id_office }});
		$("select#id_plat").prop('selectedIndex', 0);
		$("select#size").prop('selectedIndex', 0);
		$("select#qty").prop('selectedIndex', 0);
		$("#price_purchase").val("");
		$("#price_sale").val("");
		$("#purchase").modal('show');

		searchPlat();
	}

    function savePurchase(){
        var id_office = $("#id_office").find("option:selected").val();
        var id_plat = $("#id_plat").find("option:selected").val();
        var size = $("#size").find("option:selected").val();
        var qty = $("#qty").find("option:selected").val();
        var price_purchase = $("#price_purchase").val().replace(/\./g, '');
        var price_sale = $("#price_sale").val().replace(/\./g, '');

        if(id_plat.length == 0){
            Swal.fire(
                'Peringatan',
                'Jenis plat harus diisi.',
                'warning'
            );
            return false;
        }
        if(price_purchase.length == 0 || price_purchase == "0" || parseFloat(price_purchase) <= 0){
            Swal.fire(
                'Peringatan',
                'Harga beli harus diisi!.',
                'warning'
            );
            return false;
        }
        if(price_sale.length == 0 || price_sale == "0" || parseFloat(price_sale) <= 0){
            Swal.fire(
                'Peringatan',
                'Harga jual harus diisi!.',
                'warning'
            );
            return false;
        }

        $.ajax({
            url: "{{ route('platStore') }}", 
            type: "post",
            dataType: "json",
            data: {
                _token : '{{ csrf_token() }}',
                id_office : id_office,
                id_plat : id_plat,
                size : size,
                qty : qty,
                price_purchase : price_purchase,
                price_sale : price_sale,
            },
            success: function(response){
                if(response.status == "success"){
                    Swal.fire(
                        'Sukses',
                        response.message,
                        'success'
                    ).then(() => {
                        location.reload();
                    });
                }
                else{
                    Swal.fire(
                        'Gagal',
                        response.message,
                        'error'
                    );
                }
            }   
        });
    }


    function deletePlat(id) {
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
                    url: "{{ route('platDestroy', ':id') }}".replace(':id', id),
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