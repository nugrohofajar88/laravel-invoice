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
        <form class="user" method="POST" action="{{ route('userStore') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    @if ((!is_admin() && !is_center_admin()))
                        <input type="hidden" name="id_office" value="{{ auth()->user()->id_office }}">
                    @else
                        <div class="form-group">
                            <label for="id_office" class="font-weight-bold">Kantor Cabang :</label>
                            <select class="form-control @error('id_office') is-invalid @enderror" name="id_office" id="id_office">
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
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="name" class="font-weight-bold">Nama :</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{ old('name') }}">
                        @error('name')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                            <label for="group_id" class="font-weight-bold">Posisi :</label>
                            <select class="form-control @error('group_id') is-invalid @enderror" name="group_id" id="group_id">
                                <option value="">--Pilih Posisi--</option>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}" {{ old('group_id') == $group->id ? 'selected' : '' }}>{{ Str::title($group->name) }}</option>
                                @endforeach
                            </select>
                            @error('group_id')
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
                        <label for="username" class="font-weight-bold">Username :</label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" name="username" id="username" value="{{ old('username') }}">
                        @error('username')
                            <small class="text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="password" class="font-weight-bold">Password :</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="password" value="{{ old('password') }}">
                        @error('password')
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
                            <a href="{{ route('user.index') }}" class="btn btn-sm btn-primary">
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