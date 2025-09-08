@extends('layouts/app')

@section('content')
<!-- Page Heading -->
<style type="text/css">
    .no{
    width: 2%;
  }
  .type{
    vertical-align: middle;
    width: 20%; 
  } 
  .typefull{
    vertical-align: middle;
    width: 40%; 
  } 
  .no_machine{
    vertical-align: middle;
    width: 20%; 
  } 
  .status{
    vertical-align: middle;
    width: 20%; 
  } 
  .office{
    vertical-align: middle;
    width: 28%; 
  } 
  .tools{
    text-align: center;
    width: 10%;
  }   
</style>
<h1 class="h3 mb-4 text-gray-800">{{ $title }}</h1>    

<div class="card shadow mb-4">
    @if ($allowed['create'])
    <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between ">
        <div class="mb-1 mr-2">
            <a onclick="addMachine()" target="_self" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-2"></i> Tambah Data
            </a>
        </div>
    </div>    
    @endif
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm" id="dataTableMachine" width="100%" cellspacing="0">
                @if (is_center_admin() || is_admin())
                    <thead class="bg-primary text-white">
                        <tr class="text-center">
                            <th class="no no-sort">No</th>
                            <th class="no_machine">No. Mesin</th>
                            <th class="type">Jenis Mesin</th>
                            <th class="office">Kantor</th>
                            <th class="status">Terpakai</th>
                            <th class="tools"></th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr class="text-center">
                            <th>No</th>
                            <th>No. Mesin</th>
                            <th>Jenis Mesin</th>
                            <th>Kantor</th>
                            <th>Terpakai</th>
                            <th></th>
                        </tr>
                    </tfoot>
                @else
                    <thead class="bg-primary text-white">
                        <tr class="text-center">
                            <th class="no no-sort">No</th>
                            <th class="no_machine">No. Mesin</th>
                            <th class="typefull">Jenis Mesin</th>
                            <th class="status">Terpakai</th>
                            <th class="tools"></th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr class="text-center">
                            <th>No</th>
                            <th>No. Mesin</th>
                            <th>Jenis Mesin</th>
                            <th>Terpakai</th>
                            <th></th>
                        </tr>
                    </tfoot>
                @endif
                <tbody>
                    @foreach($machines as $machine)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $machine->no_machine }}</td>
                            <td>{{ $machine->cuttingType->name }}</td>
                            @if (is_center_admin() || is_admin())
                            <td>{{ Str::title( $machine->office->name) }}</td>
                            @endif
                            <td class="text-center">{{ ($machine->is_used ? 'Ya' : 'Tidak') }}</td>
                            <td class="text-center">
                                @if ($allowed['update'])
                                    <button class="btn btn-sm btn-warning" onclick="editMachine({{ $machine->id }})"><i class="fas fa-edit"></i></button>    
                                @endif
                                @if ($allowed['delete'])
                                    <button class="btn btn-sm btn-danger" onclick="deleteMachine({{ $machine->id }})"><i class="fas fa-trash"></i></button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="new_data" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Input Mesin</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
            <form id="fr_machine" >
                @csrf
                <div class="form-group">
                <label for="id_office">Kantor Cabang:</label>
                <input type="hidden" id="id" name="id" value="">
                <input type="hidden" id="header_id_office" value="{{ $id_office }}">
                <select id="id_office" name="id_office" class="custom-select">
                    @foreach ($offices as $row)
                        <option value="{{ $row->id }}">{{ Str::title($row->name) }}</option>
                    @endforeach
                </select>
                </div>
                <div class="form-group">
                <label for="id_cutting_type">Jenis Cutting:</label>
                <select id="id_cutting_type" name="id_cutting_type" class="custom-select">
                    @foreach ($cutting_types as $row)
                        <option value="{{ $row->id }}">{{ $row->name }}</option>
                    @endforeach
                </select>
                </div>  
                <div class="form-group">
                <label for="no_machine">No. Mesin:</label>
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <input type="hidden" id="prefix_machine" name="prefix_machine" value="B">
                    <span class="input-group-text" id="prefix_label">B</span>
                    </div>
                    <input type="text" class="form-control" id="no_machine" name="no_machine" value="" placeholder="00" maxlength="2">
                </div>
                </div>          
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button type="button" onclick="saveMachine()" class="btn btn-primary">Ya</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

@endsection

@section('script_footer')
<script>
    $(document).ready(function() {
        $('#dataTableMachine').DataTable({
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

        document.getElementById('no_machine').addEventListener('input', function (e) {
            let val = e.target.value.replace(/\D/g, ''); // Remove non-digits
            if (val.length > 2) val = val.slice(0, 2);   // Limit to 2 digits
            e.target.value = val;
        });

    });

    function addMachine(){
        $("#id").val("");
        if ("{{ !is_admin() && !is_center_admin() }}") {
            $("#header_id_office").val("{{ session('userdata')['id_office'] }}");
        }
        else{
            $("#header_id_office").val("");
        }
        $("#no_machine").val("");

        var id_office = $("#header_id_office").val();
		$("#id_office > option").each(function() {
            if(id_office != "" && this.value != id_office){
                $(this).remove();
            }
		});
        $("#id_office").val({{ auth()->user()->id_office }});
		$("select#id_cutting_type").prop('selectedIndex', 0);
        
		$("#new_data").modal('show');
	}

    function editMachine(id){
		var id_office = $("#header_id_office").val();
		$("#id_office > option").each(function() {
            if(id_office != "" && this.value != id_office){
                $(this).remove();
            }
		});
		$("select#id_cutting_type").prop('selectedIndex', 0);
		$("#no_machine").val("");

		$.ajax({
			url: "{{ route('machineEdit') }}", 
			type: "get",
			dataType: "json",
			data: {
				id : id
			},
			success: function(data){
				$("#id").val(data.id);
				$("#header_id_office").val(data.id_office);
				$("#id_office").val(data.id_office);
				$("#id_cutting_type").val(data.id_cutting_type).trigger('change');

				var no_machine = data.no_machine;
				$("#no_machine").val(no_machine.substr(1,2));

				$("#new_data").modal('show');
			}
		});

		
	}

    function saveMachine(){
        var no_machine = $("#no_machine").val();
        if(no_machine.length == 0){
            Swal.fire({
                title: "Peringatan",
                text: "No. Mesin harus diisi.",
                icon: "warning"
            });
			return false;
		}
        var formData = new FormData($('#fr_machine')[0]);
        $.ajax({
            url: "{{ route('machineStore') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire({
                    title: "Sukses",
                    text: "Data berhasil disimpan.",
                    icon: "success"
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                let errorMessage = 'Gagal menyimpan data.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                Swal.fire({
                    title: "Gagal",
                    text: errorMessage,
                    icon: "error"
                });
            }
        });
    }

    function deleteMachine(id) {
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
                    url: "{{ route('machineDestroy', ':id') }}".replace(':id', id),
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