@extends('layouts/app')

@section('content')
<style type="text/css">
  .no{
    width: 4%;
  }
  .tanggal{
    vertical-align: middle;
    width: 10%; 
  }
  .no_invoice{
    vertical-align: middle;
    width: 10%; 
  } 
  .nama_customer{
    vertical-align: middle;
    width: 40%; 
  } 
  .nama_customer_panjang{
    vertical-align: middle;
    width: 50%; 
  } 
  .jumlah{
    vertical-align: middle;
    width: 10%; 
  } 
  .status{
    vertical-align: middle;
    width: 10%; 
  } 
  .tools{
    width: 10%;
  }   
</style>

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ $title }}</h1>    

<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Invoice</h6>
    </div>
    <div class="card-body">
        <div class="row" style="display:@if (!is_admin() && !is_center_admin())none;@else block; @endif">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-12 pull-left">
                        <input type="hidden" id="default_id_office" value="{{ auth()->user()->id_office }}">
                        <div class="row">
                        <div class="col-md-8">
                            <div style="margin-bottom:5px;">
                            <select placeholder="Kantor Cabang" class="form-control" name="head_id_office" id="head_id_office" style="width: 50%;">
                            </select>
                            </div>    
                        </div>
                        <div class="col-md-4"></div>
                        </div>
                        <div class="row">
                        <div class="col-md-8">
                            <div style="margin-bottom:5px;">  
                            <select placeholder="Nama Customer" class="form-control" name="head_id_customer" id="head_id_customer" style="width: 50%;">
                            </select>
                            </div>
                        </div>
                        <div class="col-md-4"></div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
        </div>
        <div class="table-responsive">
            <input type="hidden" name="invoice_type" id="invoice_type" value="{{ $invoice_type }}">
            <input type="hidden" name="id_office" id="id_office" value="">
            <input type="hidden" name="id_customer" id="id_customer" value="">
            <table class="table table-bordered table-sm" id="list_data" width="100%" cellspacing="0">
                @if ($invoice_type == '')
                    <thead class="bg-primary text-white">
                        <tr class="text-center">
                            <th class="no no-sort">No</th>
                            <th class="tanggal">Tanggal</th>
                            <th class="no_invoice">No. Invoice</th>
                            <th class="nama_customer">Nama Customer</th>
                            <th class="jumlah">Jumlah</th>
                            <th class="status">Status</th>
                            <th class="tools"></th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>No. Invoice</th>
                            <th>Nama Customer</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </tfoot>
                @else
                    <thead class="bg-primary text-white">
                        <tr class="text-center">
                            <th class="no no-sort">No</th>
                            <th class="tanggal">Tanggal</th>
                            <th class="no_invoice">No. Invoice</th>
                            <th class="nama_customer_panjang">Nama Customer</th>
                            <th class="jumlah">Jumlah</th>
                            <th class="tools"></th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>No. Invoice</th>
                            <th>Nama Customer</th>
                            <th>Jumlah</th>
                            <th></th>
                        </tr>
                    </tfoot>
                @endif
                
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('script_footer')
<script>
    $(document).ready(function() {

        if ($('#head_id_office').length > 0) {
			$.ajax({
				url: "{{ route('getOffices') }}", 
				type: "get",
				dataType: "json",
				data: {
				},
				success: function(result){

		  			$("#head_id_office").select2({
		  				data : result.data,
		  				theme: 'bootstrap4',
		  				placeholder: "--Pilih Kantor Cabang--",
		  			});

		  			var id_office = $("#default_id_office").val();

		  			if(id_office.length > 0){
		  				$('#head_id_office').val(id_office).trigger('change');
		  			}
				}
			});
		}

        $('#head_id_office').on('change', function (e) {
		  	var id_office = $("#head_id_office").find("option:selected").val();

            $("#id_office").val(id_office);
            
            $.ajax({
                url: "{{ route('getCustomers') }}", 
                type: "get",
                dataType: "json",
                data: {
                    id_office : id_office
                },
                success: function(result){
                    if ($('#head_id_customer').hasClass("select2-hidden-accessible")) {
                        // Select2 has been initialized
                        $("#head_id_customer").select2('destroy');
                    }
                    $("#head_id_customer").html("");
                    $("#head_id_customer").select2({
                        data : result.data,
                        theme: 'bootstrap4',
                        placeholder: "--Pilih Customer--",
                    });

                    table.ajax.reload();
                }
            });		
		});

        $('#head_id_customer').on('select2:select', function (e) {
		  	var data = e.params.data;

            $("#id_customer").val(data.id);
            table.ajax.reload();
		});

        let columns = [
            { data: "id_office", className: "text-center" },
            { data: "transacted_on", className: "text-center" },
            { data: "invoice_number", className: "text-center" },
            { data: "name_customer" },
            { data: "total", className: "text-right" }
        ];
        if($("#invoice_type").val() == ''){
            columns.push({ data: "status_label", className: "text-center" });
        }

        // Kolom action
        columns.push({
            data: "id_invoice",
            className: "text-center",
            createdCell: function (td, cellData, rowData) {
                $(td).html(rowData.tools);
            }
        });

        let table = $('#list_data').DataTable({
            processing: true,
            ajax: {
                url: "{{ route('getInvoices') }}",
                data: function (d) {
                    d.id_office    = $("#id_office").val();
                    d.id_customer  = $("#id_customer").val();
                    d.invoice_type = $("#invoice_type").val();
                }
            },
            columns: columns,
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

    function deleteSales(id) {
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
                    url: "{{ route('salesDestroy', ':id') }}".replace(':id', id),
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