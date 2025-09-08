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
        <form class="user" method="POST" action="{{ route('salesUpdate', $sales->id) }}">
            @csrf
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    @if ((!is_admin() && !is_center_admin()))
                        <input type="hidden" name="id_office" value="{{ $sales->id_office }}">
                    @else
                        <div class="form-group">
                            <label for="id_office" class="font-weight-bold">Kantor Cabang :</label>
                            <select class="form-control @error('id_office') is-invalid @enderror" name="id_office" id="id_office">
                                <option value="">--Pilih Kantor Cabang--</option>
                                @foreach ($offices as $office)
                                    <option value="{{ $office->id }}" {{ $sales->id_office == $office->id ? 'selected' : '' }}>{{ Str::title($office->name) }}</option>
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
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="nik" class="font-weight-bold">NIK :</label>
                        <input type="text" class="form-control @error('nik') is-invalid @enderror" name="nik" id="nik" value="{{ $sales->nik}}">
                        @error('nik')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="phone" class="font-weight-bold">Telp :</label>
                        <input type="text" class="form-control" name="phone" id="phone" value="{{ empty($sales->phone) ? old('phone') : $sales->phone }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="name" class="font-weight-bold">Nama :</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{ $sales->name }}">
                        @error('name')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="email" class="font-weight-bold">Email :</label>
                        <input type="text" class="form-control @error('email') is-invalid @enderror" name="email" id="email" value="{{ $sales->email }}">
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
                        <label for="address" class="font-weight-bold">Address :</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" id="address" value="{{ empty($sales->address) ? old('address') : $sales->address }}">
                        @error('address')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row">
                @if ($allowed['update'])
                    <div class="col-6">
                        <div class="form-group text-right">
                            <a href="{{ route('sales.index') }}" class="btn btn-sm btn-primary">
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