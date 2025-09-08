@extends('layouts/app')

@section('content')
<style type="text/css">  

</style>
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ $title }}</h1>    

<div class="card shadow mb-4">
    <div class="card-body">
        <form class="user">
            @csrf
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="id_office" class="font-weight-bold">Kantor Cabang :</label>
                        <select class="form-control @error('id_office') is-invalid @enderror" name="id_office" id="id_office" disabled>
                            @foreach ($offices as $office)
                                <option value="{{ $office->id }}" {{ $plat->id_office == $office->id ? 'selected' : '' }}>{{ Str::title($office->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label class="font-weight-bold" for="id_plat">Jenis Plat:</label>
                        <select id="id_plat" name="id_plat" class="form-control" disabled>
                        @foreach ($plat_types as $row)
                            <option value="{{ $row->id }}" {{ $plat->id_plat == $row->id ? 'selected' : '' }}>{{ Str::title($row->name) }}</option>
                        @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="col-md-12 form-group">
                        <label class="font-weight-bold">Ukuran :</label>
                    </div>
                    <div class="col-md-12 form-group">
                        <table class="table table-condensed">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 20%;">Size</th>
                                    <th class="text-center" style="width: 40%;">Harga Jual</th>
                                    <th class="text-center" style="width: 25%;">Disc </th>
                                    <th class="text-center" style="width: 15%;">Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($existing_plat as $row)
                                    <tr>
                                        <td class="text-center">
                                            <input type="hidden" class="form-control input-sm" name="id_price[]" value="{{ $row->id }}">
                                            <input type="hidden" class="form-control input-sm name_size" name="name_size[]" value="{{ $row->size }}">
                                            {{ $row->size}} mm
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                <span class="input-group-text">Rp.</span>
                                                </div>
                                                <input type="text" class="form-control input-sm money text-right" name="price[]" value="{{ $row->price }}">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input type="text" class="form-control input-sm disc" name="discount[]" value="{{ $row->discount }}" style="text-align:center;">
                                                <div class="input-group-append">
                                                <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <input type="input" class="form-control input-sm disc text-right fs-1" name="qty[]" value="{{ $row->qty }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                @if ($allowed['update'])
                    <div class="col-6">
                        <div class="form-group text-right">
                            <a href="{{ route('plat.index') }}" class="btn btn-sm btn-primary">
                                <i class="fas"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group text-left">
                            <button name="btn_submit" id="btn_submit" onclick="savePrices()" class="btn btn-sm btn-success">Simpan</button>
                        </div>
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>

@endsection

@section('script_footer')
    <script type="text/javascript"> 
        $(document).ready(function(){
            $('.money').mask('000.000.000', {reverse: true});
            $('.disc').mask('000', {reverse: true});
        }); 

        function savePrices() {
            event.preventDefault();
            let form = $('form')[0];
            let formData = new FormData(form);

            // Validasi sebelum submit
            let prices = $('input[name="price[]"]').map(function() { return $(this).val().replace(/\./g, ''); }).get();
            let discounts = $('input[name="discount[]"]').map(function() { return $(this).val(); }).get();
            let qtys = $('input[name="qty[]"]').map(function() { return $(this).val(); }).get();
            for (let i = 0; i < prices.length; i++) {
                let price_sale = prices[i];
                if(price_sale.length == 0 || price_sale == "0" || parseFloat(price_sale) <= 0){
                    Swal.fire(
                        'Peringatan',
                        'Harga jual harus diisi dan lebih dari 0!.',
                        'warning'
                    );
                    return false;
                }
                let discount = discounts[i];
                if(discount.length == 0){
                    Swal.fire(
                        'Peringatan',
                        'Diskon harus diisi!.',
                        'warning'
                    );
                    return false;
                }
                if(parseFloat(discount) < 0 || parseFloat(discount) > 99){
                    Swal.fire(
                        'Peringatan',
                        'Diskon harus antara 0 - 99%.',
                        'warning'
                    );
                    return false;
                }
                let qty = qtys[i];
                if(qty.length == 0){
                    Swal.fire(
                        'Peringatan',
                        'Qty harus diisi!.',
                        'warning'
                    );
                    return false;
                }
                if(parseFloat(qty) < 0){
                    Swal.fire(
                        'Peringatan',
                        'Qty tidak boleh kurang dari 0.',
                        'warning'
                    );
                    return false;
                }
            }

            $.ajax({
                url: "{{ route('platUpdate', $plat->id) }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                enctype: 'multipart/form-data',
                beforeSend: function() {
                    $('#btn_submit').prop('disabled', true);
                    $('#btn_submit').html('Menyimpan...');
                },
                success: function(response) {
                    if(response.status == "success"){
                        Swal.fire({
                            title: "Berhasil",
                            text: response.message,
                            icon: "success"
                        }).then(() => {
                            window.location.href = "{{ route('plat.index') }}";
                        });
                    } else {
                        Swal.fire({
                            title: "Gagal",
                            text: response.message,
                            icon: "error"
                        });
                    }
                },
                error: function(xhr, status, error) {
                    let errorMessage = xhr.status + ': ' + xhr.statusText;
                    Swal.fire({
                        title: "Gagal",
                        text: "Error - " + errorMessage,
                        icon: "error"
                    });
                },
                complete: function() {
                    $('#btn_submit').prop('disabled', false);
                    $('#btn_submit').html('Simpan');
                }
            });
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