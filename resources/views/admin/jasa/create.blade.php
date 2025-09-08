@extends('layouts/app')

@section('content')
<style type="text/css">  

</style>
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ $title }}</h1>    

<div class="card shadow mb-4">
    <div class="card-body">

        <form id="form" name="form" class="user" method="POST" action="{{ route('serviceStore') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label class="font-weight-bold" for="id_cutting">Jenis Mesin:</label>
                        <input type="{{ isset($jasa) ? 'text' : 'hidden' }}" class="form-control" value="{{ $jasa->cutting->name ?? '' }}" readonly>
                        <select id="id_cutting" name="id_cutting" {{ isset($jasa) ? 'hidden' : '' }} class="form-control" required onchange="generateHargaJasa()">
                            @foreach ($cutting_types as $row)
                            @if (isset($jasa) && $jasa->id_cutting_type == $row->id)
                                <option value="{{ $row->id }}" selected>{{ Str::title($row->name) }}</option>
                            @else
                                <option value="{{ $row->id }}">{{ Str::title($row->name) }}</option>
                            @endif
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <input type="hidden" id="id" value="{{ $jasa->id ?? '' }}">
                        <label class="font-weight-bold"  for="id_plat">Jenis Plat:</label>
                        <input type="{{ isset($jasa) ? 'text' : 'hidden' }}" class="form-control" value="{{ $jasa->plat_type->name ?? '' }}" readonly>
                        <select id="id_plat" name="id_plat" {{ isset($jasa) ? 'hidden' : '' }} class="form-control"  required onchange="generateHargaJasa()">
                            @foreach ($plat_types as $row)
                                @if (isset($jasa) && $jasa->id_plat == $row->id)
                                    <option value="{{ $row->id }}" selected>{{ Str::title($row->name) }}</option>                                    
                                @else
                                    <option value="{{ $row->id }}">{{ Str::title($row->name) }}</option>
                                @endif
                                
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label class="font-weight-bold">Ukuran :</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <div id="list_items" class="table-responsive" style="border: 0px;"> 
                        <table class="table table-bordered table-condensed">
                            <thead>
                            <tr>
                                <th class="text-center" rowspan="2" style="width: 11%;">Ukuran (mm)</th>
                                <th class="text-center" colspan="4" style="width: 68%;">Harga (Rp)</th>
                                <th class="text-center" rowspan="2" style="width: 10%;">Discount (%)</th>
                                <th class="text-center" rowspan="2" style="width: 11%;"></th>
                            </tr>
                            <tr>
                                <th class="text-center" style="width: 17%;">Easy</th>
                                <th class="text-center" style="width: 17%;">Medium</th>
                                <th class="text-center" style="width: 17%;">Difficult</th>
                                <th class="text-center" style="width: 17%;">Per Minute</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr> 
                                    <td class="text-center">
                                        <input type="hidden" class="form-control input-sm" name="id_price[]" value="">
                                        <select class="custom-select name_size" name="name_size[]" onchange="checkSize(this)">
                                            @foreach ($plat_sizes as $row)
                                                <option value="{{ $row->size }}">{{ $row->size }}</option>                                         
                                            @endforeach
                                            <option value="0">Custom</option>
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <input type="text" class="form-control input-sm money text-right" name="easy[]" value="">
                                    </td>
                                    <td class="text-center">
                                        <input type="text" class="form-control input-sm money text-right" name="medium[]" value="">
                                    </td>
                                    <td class="text-center">
                                        <input type="text" class="form-control input-sm money text-right" name="difficult[]" value="">
                                    </td>
                                    <td class="text-center">
                                        <input type="text" class="form-control input-sm money text-right" name="perminute[]" value="">
                                    </td>
                                    <td class="text-center">
                                        <input type="text" class="form-control input-sm disc text-center" name="discount[]" value="">
                                    </td>
                                    <td class="text-center">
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
            </div>
            <div class="row">
                @if ($allowed['update'])
                    <div class="col-6">
                        <div class="form-group text-right">
                            <a href="{{ route('service.index') }}" class="btn btn-sm btn-primary">
                                <i class="fas"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group text-left">
                            <button name="btn_submit" id="btn_submit" class="btn btn-sm btn-success">Simpan</button>
                        </div>
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-custom">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
        <div class="modal-body">
            <form class="form-horizontal">
                <div class="form-group row">
                <label for="input_custom" class="col-sm-4 col-form-label">Size: </label>
                <div class="col-sm-8">
                    <input type="text" class="input-sm form-control" id="input_custom" placeholder="Custom Size" onkeypress="return isDecimal(event, this)">
                </div>
                </div>

            </form>
            <div class="float-right">
            <button type="button" class="btn btn-sm btn-danger" onclick="closeCustomeSize()">Batal</button>
            <button type="button" class="btn btn-sm btn-primary" onclick="saveCustomSize(this)">Simpan</button>
            </div>
        </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

@endsection

@php
    $platSizeOptions = '';
    foreach ($plat_sizes as $row) {
        $platSizeOptions .= '<option value="' . $row->size . '">' . $row->size . '</option>';
    }
    $platSizeOptions .= '<option value="0">Custom</option>';
@endphp

@section('script_footer')
    <script type="text/javascript"> 
        $(document).ready(function(){
            $('#btn_submit').on('click', function(e){
                e.preventDefault();

                var is_empty = false;
                var rows = 0;
                $('#list_items table > tbody tr').each(function() {
                    rows ++;

                    var size = $(this).find('td').eq(0).find('select').find('option:selected').val();
                    var easy    = $(this).find('td').eq(1).find('input').val();
                    var medium    = $(this).find('td').eq(2).find('input').val();
                    var difficult    = $(this).find('td').eq(3).find('input').val();
                    var perminute    = $(this).find('td').eq(4).find('input').val();
                    if(easy.length == 0 && medium.length == 0 && difficult.length == 0 && perminute.length == 0 && rows == 1){
                        is_empty = true;

                        Swal.fire({
                            title: "Peringatan",
                            html: "Pada baris ukuran (<strong>" + size + "mm</strong>), kolom harga harus diisi minimal salah satu!",
                            icon: "error"
                        });
                        return false;
                    }
                });
                
                if(is_empty || isDuplicateSize()){
                    return false;
                }
                else{
                    $('#form').submit();
                }
            });

            generateHargaJasa();
        }); 

        function generateHargaJasa() {
            var id_plat = $('#id_plat').val();
            var id_cutting_type = $('#id_cutting').val();

            if(id_plat > 0 && id_cutting_type > 0){
                $.ajax({
                    url: "{{ route('serviceGeneratePrice') }}",
                    type: "GET",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id_plat: id_plat,
                        id_cutting_type: id_cutting_type
                    },
                    dataType: "html",
                    success: function(response) {
                        $('#list_items table > tbody').html(response);

                        $('.money').mask('000.000.000', {reverse: true});
                        $('.disc').mask('000', {reverse: true});
                    }
                });
            }
            return false;
        }

        function isDuplicateSize() {
            var sizes = [];
            var is_duplicate = false;
            $('#list_items table > tbody tr').each(function() {
                var size = $(this).find('td').eq(0).find('select').find('option:selected').val();
                var easy    = $(this).find('td').eq(1).find('input').val();
                var medium    = $(this).find('td').eq(2).find('input').val();
                var difficult    = $(this).find('td').eq(3).find('input').val();
                var perminute    = $(this).find('td').eq(4).find('input').val();
                if(sizes.includes(size) && size != "0" && (easy.length > 0 || medium.length > 0 || difficult.length > 0 || perminute.length > 0)){
                    Swal.fire({
                        title: "Peringatan",
                        html: "Ukuran (<strong>" + size + "mm</strong>) telah terdaftar!",
                        icon: "error"
                    });
                    is_duplicate = true;
                    return true;
                }
                if (size) {
                    sizes.push(size);
                }
            });
            return is_duplicate;
        }

        function isExistEmptyRow() {
            var is_empty = false;
            $('#list_items table > tbody tr').each(function() {
                var size = $(this).find('td').eq(0).find('select').find('option:selected').val();
                var easy    = $(this).find('td').eq(1).find('input').val();
                var medium    = $(this).find('td').eq(2).find('input').val();
                var difficult    = $(this).find('td').eq(3).find('input').val();
                var perminute    = $(this).find('td').eq(4).find('input').val();
                if(easy.length == 0 && medium.length == 0 && difficult.length == 0 && perminute.length == 0){
                    is_empty = true;

                    Swal.fire({
                        title: "Peringatan",
                        html: "Pada baris ukuran (<strong>" + size + "mm</strong>), kolom harga harus diisi minimal salah satu!",
                        icon: "error"
                    });
                    return true;
                }
            });

            return is_empty;
        }

        var platSizeOptions = `{!! $platSizeOptions !!}`;
        function addItem() {
            // Forbidden if value of easy, medium, difficult and perminute are all empty or
            // Duplicate size
            if(isExistEmptyRow()){
                return false;
            }
            else if(isDuplicateSize()){
                return false;
            }
            else{
                var html = '' +
                '<tr>' +
                '    <td class="text-center">' +
                '        <input type="hidden" class="form-control input-sm" name="id_price[]" value="">' +
                '        <select class="custom-select name_size" name="name_size[]" onchange="checkSize(this)">' +
                            platSizeOptions +
                '        </select>' +
                '    </td>' +
                '    <td class="text-center">' +
                '        <input type="text" class="form-control input-sm money text-right" name="easy[]" value="">' +
                '    </td>' +
                '    <td class="text-center">' +
                '        <input type="text" class="form-control input-sm money text-right" name="medium[]" value="">' +
                '    </td>' +
                '    <td class="text-center">' +
                '        <input type="text" class="form-control input-sm money text-right" name="difficult[]" value="">' +
                '    </td>' +
                '    <td class="text-center">' +
                '        <input type="text" class="form-control input-sm money text-right" name="perminute[]" value="">' +
                '    </td>' +
                '    <td class="text-center">' +
                '        <input type="text" class="form-control input-sm disc text-center" name="discount[]" value="">' +
                '    </td>' +
                '    <td class="text-center">' +
                '        <div>' +
                '            <button type="button" class="btn btn-sm btn-primary" onclick="addItem(this)"><i class="fa fa-plus"></i></button>' +
                '            <button type="button" class="btn btn-sm btn-danger" onclick="subItem(this)"><i class="fa fa-minus"></i></button>' +
                '        </div>' +
                '    </td>' +
                '</tr>';

                $('#list_items table > tbody').append(html);

                $('.money').mask('000.000.000', {reverse: true});
                $('.disc').mask('000', {reverse: true});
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
                $(tr).find('td').eq(0).find('select').prop('selectedIndex', 0);//ukuran col
                $(tr).find('td').eq(1).find('input[type=text]').val("");//easy col
                $(tr).find('td').eq(2).find('input[type=text]').val("");//medium col
                $(tr).find('td').eq(3).find('input[type=text]').val("");//difficult col
                $(tr).find('td').eq(4).find('input[type=text]').val("");//perminute
                $(tr).find('td').eq(5).find('input[type=text]').val("");//discount col
            }
        }

        function checkSize(elm){
            var value = $(elm).find(":selected").val();

            if(value == 0){
                $(elm).addClass("custom_size_process");
                $("#input_custom").val("");
                $("#modal-custom").modal("show");
            }else{
                $(elm).removeClass("custom_size_process");
            }
        }

        function saveCustomSize(elm){
            var size = $("#input_custom").val();
            if((size.trim()).length > 0){
                $.ajax({
                    url: "{{ route('serviceaveCustomSize') }}",
                    type: "post",
                    dataType: "json",
                    data: {
                        _token : "{{ csrf_token() }}",
                        size : size
                    },
                    success: function(result){
                        if(result.success == 1){
                            var select_length = $('select.custom_size_process option').length;
                            $('select.name_size').each(function(i, obj) {
                                $(obj).find("option").eq(result.index).before($('<option>', {value: size, text: size})); 
                            });

                            $("select.custom_size_process").val(size);
                            $("select.custom_size_process").removeClass("custom_size_process");
                            $("#modal-custom").modal("hide");
                        }
                        else{
                            Swal.fire({
                                title: "Gagal",
                                text: result.msg,
                                icon: "error"
                            });
                        }
                    }
                });
            }
            else{
                alert("Masukkan ukuran custom");
            }
        }

        function closeCustomeSize(){
            $("#input_custom").val("");
            $("select.custom_size_process").prop('selectedIndex', 0);
            $("select.custom_size_process").removeClass("custom_size_process");
            $("#modal-custom").modal("hide");
        }
        
    </script>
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