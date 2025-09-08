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
        <form class="user" method="POST" action="{{ route('customerStore') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    @if ((!is_admin() && !is_center_admin()))
                        <input type="hidden" name="id_office" value="{{ auth()->user()->id_office }}">
                        <div class="form-group">
                            <label for="id_sales" class="font-weight-bold">Sales :</label>
                            <select class="form-control @error('id_sales') is-invalid @enderror" name="id_sales" id="id_sales">
                                <option value="0">--Pilih Sales--</option>
                                @foreach ($sales as $item)
                                    <option value="{{ $item->id }}">{{ Str::title($item->name) }}</option>
                                @endforeach
                            </select>
                            @error('id_sales')
                                <small class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                                </small>
                            @enderror
                        </div>
                    @else
                        <div class="form-group">
                            <label for="id_office" class="font-weight-bold">Kantor Cabang :</label>
                            <select class="form-control @error('id_office') is-invalid @enderror" name="id_office" id="id_office" onchange="changeOffice(this)">
                                <option value="">--Pilih Kantor Cabang--</option>
                                @foreach ($offices as $office)
                                    <option value="{{ $office->id }}" {{ auth()->user()->id_office == $office->id ? 'selected' : '' }}>{{ Str::title($office->name) }}</option>
                                @endforeach
                            </select>
                            @error('id_office')
                                <small class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                                </small>
                            @enderror
                        </div>
                    @endif
                </div>
            </div>
            @if ((is_admin() || is_center_admin()))   
            <div class="row">
                <div class="col-md-6 col-sm-12">                                     
                    <div class="form-group">
                        <label for="id_sales" class="font-weight-bold">Sales :</label>
                        <select class="form-control @error('id_sales') is-invalid @enderror" name="id_sales" id="id_sales">
                            <option value="0">--Pilih Sales--</option>
                            @foreach ($sales as $item)
                                <option @if ($item->id_office != auth()->user()->id_office)
                                    style="display:none;"
                                @endif
                                data-id_office="{{ $item->id_office }}" value="{{ $item->id }}">{{ Str::title($item->name) }}</option>
                            @endforeach
                        </select>
                        @error('id_sales')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>                    
                </div>
            </div>
            @endif
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="name" class="font-weight-bold">Nama :</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{ old('name')}}">
                        @error('name')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="name_contact" class="font-weight-bold">Nama Contact :</label>
                        <input type="text" class="form-control" name="name_contact" id="name_contact" value="{{ old('name_contact') }}">
                    </div>
                </div>                
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="address" class="font-weight-bold">Alamat :</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" id="address" value="{{ old('address') }}">
                        @error('address')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="phone" class="font-weight-bold">Telp :</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" id="phone" value="{{ old('phone') }}">
                        @error('phone')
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
                        <label for="email" class="font-weight-bold">Email :</label>
                        <input type="text" class="form-control @error('email') is-invalid @enderror" name="email" id="email" value="{{ old('email') }}">
                        @error('email')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row">
                @if ($allowed['create'])
                    <div class="col-6">
                        <div class="form-group text-right">
                            <a href="{{ route('customer.index') }}" class="btn btn-sm btn-primary">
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

@endsection

@section('script_footer')
    <script>
        function changeOffice(obj){
            var id_office = $(obj).find("option:selected").val();
            $('#id_sales option').each(function() {
                if ($(this).data('id_office') == id_office) {
                    $(this).show();
                }
                else{
                    $(this).hide();
                }
            });
            $('#id_sales option[value="0"]').prop('selected', true);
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