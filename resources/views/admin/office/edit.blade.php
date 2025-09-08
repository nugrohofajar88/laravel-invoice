@extends('layouts/app')

@section('content')
<style type="text/css">  
    .no{
        width: 2%;
    }
    .nama{
        vertical-align: middle;
        width: 25%; 
    }   
    .alamat{
        vertical-align: middle;
        width: 45%; 
    } 
    .telp{
        vertical-align: middle;
        width: 18%; 
    } 
    .tools{
        width: 8%;
    }   
</style>
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ $title }}</h1>    

<div class="card shadow mb-4">
    <div class="card-body">
        <form class="user" method="POST" action="{{ route('officeUpdate', $office->id) }}">
            @csrf
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="name" class="font-weight-bold">Nama :</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{ $office->name }}">
                        @error('name')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="address" class="font-weight-bold">Alamat :</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" id="address" value="{{ $office->address }}">
                        @error('address')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="city" class="font-weight-bold">Kota :</label>
                        <input type="text" class="form-control @error('city') is-invalid @enderror" name="city" id="city" value="{{ $office->city }}">
                        @error('city')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="phone" class="font-weight-bold">Telp :</label>
                        <input type="text" class="form-control" name="phone" id="phone" value="{{ empty($office->phone) ? old('phone') : $office->phone }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="website" class="font-weight-bold">Website :</label>
                        <input type="text" class="form-control" name="website" id="website" value="{{ empty($office->website) ? old('website') : $office->website }}">
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="email" class="font-weight-bold">Email :</label>
                        <input type="text" class="form-control @error('email') is-invalid @enderror" name="email" id="email" value="{{ empty($office->email) ? old('email') : $office->email }}">
                        @error('email')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="min_stock" class="font-weight-bold">Stok Reminder :</label>
                        <input type="text" class="form-control" name="min_stock" id="min_stock" value="{{ empty($office_settings->MIN_STOCK) ? old('min_stock') : $office_settings->MIN_STOCK }}" onkeypress="return isDecimal(event, this)">
                        @error('min_stock')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="sales_compensation_percentage" class="font-weight-bold">Komisi Sales (%) :</label>
                        <input type="text" class="form-control" 
                        name="sales_compensation_percentage" id="sales_compensation_percentage" value="{{ empty($office_settings->SALES_COMPENSATION_PERCENTAGE) ? old('sales_compensation_percentage') : $office_settings->SALES_COMPENSATION_PERCENTAGE }}" 
                        onkeypress="return isDecimal(event, this)">
                        @error('sales_compensation_percentage')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="invoice_person_name" class="font-weight-bold">Nama Pengesahan Invoice :</label>
                        <input type="text" class="form-control" name="invoice_person_name" id="invoice_person_name" value="{{ empty($office_settings->INVOICE_PERSON_NAME) ? old('invoice_person_name') : $office_settings->INVOICE_PERSON_NAME }}" placeholder="Nama Admin Keuangan">
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="invoice_person_position" class="font-weight-bold">Jabatan Pengesahan Invoice :</label>
                        <input type="text" class="form-control" name="invoice_person_position" id="invoice_person_position" value="{{ empty($office_settings->INVOICE_PERSON_POSITION) ? old('invoice_person_position') : $office_settings->INVOICE_PERSON_POSITION }}" placeholder="Jabatan Admin Keuangan">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <label for="" class="font-weight-bold mr-4">Rekening :</label>
                </div>
                <div class="col-md-12 col-sm-12" id="list_items">
                    <table class="table table-condensed">
                        <thead>
                        <tr>
                            <th style="width: 30%;">Nama Bank</th>
                            <th style="width: 30%;">No. Rekening</th>
                            <th style="width: 30%;">Nama Pemilik </th>
                            <th style="width: 10%;"></th>
                        </tr>
                        </thead>
                        <tbody>
                            @if ($office_banks->count() > 0)
                            @for ($i = 0; $i < $office_banks->count(); $i++)
                                <tr>
                                    <td align="center">
                                        <input type="text" class="form-control input-sm nama_bank" name="nama_bank[]" value="{{ $office_banks[$i]->name }}">
                                    </td>
                                    <td align="center">
                                        <input type="text" class="form-control input-sm" name="norek[]" value="{{ $office_banks[$i]->number_account }}">
                                    </td>
                                    <td align="center">
                                        <input type="text" class="form-control input-sm" name="nama_pemilik[]" value="{{ $office_banks[$i]->owner_name }}">
                                    </td>
                                    <td align="center">
                                        <div>
                                        <button type="button" class="btn btn-sm btn-primary" onclick="addItem(this)"><i class="fa fa-plus"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="subItem(this)"><i class="fa fa-minus"></i></button>
                                    </div>
                                    </td>
                                </tr>
                            @endfor
                                
                            @endif
                            <tr>
                                <td align="center">
                                    <input type="text" class="form-control input-sm nama_bank" name="nama_bank[]" value="">
                                </td>
                                <td align="center">
                                    <input type="text" class="form-control input-sm" name="norek[]" value="">
                                </td>
                                <td align="center">
                                    <input type="text" class="form-control input-sm" name="nama_pemilik[]" value="">
                                </td>
                                <td align="center">
                                    <div>
                                        <button type="button" class="btn btn-sm btn-primary" onclick="addItem(this)"><i class="fa fa-plus"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="subItem(this)"><i class="fa fa-minus"></i></button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row" {{ (!is_admin() && !is_center_admin()) ? 'style=display:none;' : '' }}>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">                        
                        <div class="custom-checkbox">
                            <label for="active" class="font-weight-bold mr-4">Status :</label>
                            <input type="checkbox" class="custom-control-input" name="active" id="active" value="1" {{ ($office->active) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="active">Aktif</label>
                        </div>
                    </div>
                </div>
            </div>
            @if ($allowed['update'])
                <div class="row">
                    <div class="col-6">
                        <div class="form-group text-right">
                            <a href="{{ route('office.index') }}" class="btn btn-sm btn-primary">
                                <i class="fas"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group text-left">
                            <button name="btn_submit" id="btn_submit" class="btn btn-sm btn-success">Simpan</button>
                        </div>
                    </div>
                </div>
            @endif
        </form>
    </div>
</div>

@endsection

@section('script_footer')
    @session('error')
        <script>
            Swal.fire({
                title: "Gagal",
                text: "{{ session('error') }}",
                icon: "error"
            });
        </script>
    @endsession

    <script>
        $(document).ready(function() {
            $('#btn_submit').on('click', function(e){
                e.preventDefault();
                var isValid = true;

                // Validate bank name
                $('input[name="nama_bank[]"]').each(function() {
                    var number = $(this).closest("tr").find("td:eq(1)").find("input").val();
				    var owner = $(this).closest("tr").find("td:eq(2)").find("input").val();

                    if ($(this).val().trim() === '' && (number.length > 0 || owner.length > 0)) {
                        isValid = false;
                        $(this).addClass('is-invalid');
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });

                if (isValid) {
                    $('form').submit();
                } else {
                    Swal.fire({
                        title: "Error",
                        text: "Harap mengisi nama bank.",
                        icon: "error"
                    });
                }
            });
        });
        function addItem(elm) {
            var tr      = $(elm).closest('tr');
            var bank    = $(tr).find('td').eq(0).find('input[type=text]').val();
            var norek 	= $(tr).find('td').eq(1).find('input[type=text]').val();
            var pemilik	= $(tr).find('td').eq(2).find('input[type=text]').val();

            if(bank.length == 0){
                return false;
            }

            if(norek.length == 0){
                return false;
            }

            if(pemilik.length == 0){
                return false;
            }		

            var is_not_complete_exist = false;
            $('#list_items > table > tbody > tr').each(function(index, row){
                var bank    = $(row).find('input[name="nama_bank[]"]').val();
                var norek 	= $(row).find('input[name="norek[]"]').val();
                var pemilik	= $(row).find('input[name="nama_pemilik[]"]').val();

                if(bank.length == 0 || norek.length == 0 || pemilik.length == 0){
                    is_not_complete_exist = true;
                }
            });

            if(!is_not_complete_exist) {
                var html = '<tr>'+
                '<td align="center">'+
                    '<input type="text" class="form-control input-sm nama_bank" name="nama_bank[]" value="">'+
                '</td>'+
                '<td align="center">'+
                    '<input type="text" class="form-control input-sm" name="norek[]" value="">'+
                '</td>'+
                '<td align="center">'+
                    '<input type="text" class="form-control input-sm" name="nama_pemilik[]" value="">'+
                '</td>'+
                '<td align="center">'+
                    '<div>'+
                    '<button type="button" class="btn btn-sm btn-primary" onclick="addItem(this)"><i class="fa fa-plus"></i></button> '+
                    '<button type="button" class="btn btn-sm btn-danger" onclick="subItem(this)"><i class="fa fa-minus"></i></button>'+
                    '</div>'+
                '</td>'+
                '</tr>'
                $('#list_items table > tbody').append(html);

            }
        }

        function subItem(elm) {
            var rows	= $('#list_items > table > tbody').find('tr');
            
            var tr      = $(elm).closest('tr');
            var index	= $(tr).index();

            if(index > 0 || rows.length > 1){
                $(tr).remove();
            }
            else {
                $(tr).find('td').eq(0).find('input[type=hidden]').val("");
                $(tr).find('td').eq(0).find('input[type=text]').val("");
                $(tr).find('td').eq(1).find('input[type=text]').val("");
                $(tr).find('td').eq(2).find('input[type=text]').val("");
            }
        }
    </script>
@endsection