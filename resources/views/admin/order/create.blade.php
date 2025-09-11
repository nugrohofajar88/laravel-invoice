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
    .fab-wrapper {
        position: fixed;
        bottom: 20px;
        right: 20px;
        display: flex;
        align-items: center;
    }

    .fab {
        width: 60px;
        height: 60px;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1050;
    }

    .fab-label {
        margin-right: 10px;
        background: rgba(0, 0, 0, 0.75);
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        opacity: 0;
        transform: translateX(10px);
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .fab-wrapper:hover .fab-label {
        opacity: 1;
        transform: translateX(0);
    }
</style>

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ $title }}</h1>    

<div class="card shadow mb-4">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6 col-xs-12">
                <h6 class="m-0 font-weight-bold text-primary">{{ $today }}</h6>
            </div>
            <div class="col-md-6 col-xs-12" style="text-align: right;">
                <input type="hidden" id="total_cart" value="{{ $cart['total'] ?? 0 }}">
                <span style="position: relative; display: inline-block;" class="text-primary"><i class="fa fa-shopping-cart" style="font-size: 24px;"></i> Rp. 
                    @if (!empty($cart['items']) > 0)
                        {{ number_format($cart['total'], 0, ',', '.') }}                        
                    @else
                        0
                    @endif
                </span>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row" style="display: block;">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-12 pull-left">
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
                                    <form class="form-horizontal">
                                        <div class="form-group row">
                                        <div class="col-sm-6" style="padding-right: 0px;">
                                            <select placeholder="Nama Customer" class="form-control" name="head_id_customer" id="head_id_customer" style="width: 100%;">
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <button style="width: 50px;" id="button_rank" type="button" data-text="" class="btn btn-block btn-primary" onclick="showDetailRank(this)"><i class="fa fa-trophy"></i></button>
                                        </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-4"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="fab-wrapper">
  <span class="fab-label">Tambah Barang</span>
  <button class="btn btn-primary btn-lg rounded-circle shadow fab">
    <i class="fa fa-plus"></i>
  </button>
</div>

            <div class="col-md-12" style="margin:10px 0px;">
                <form autocomplete="off" name="cart" id="cart" method="post" action="transactions/payments" target="_self" enctype="multipart/form-data">
                    <input type="hidden" id="default_id_office" value="{{ auth()->user()->id_office }}">
                    <input type="hidden" name="id_office" id="id_office" value="{{ $products["id_office"] ?? "" }}">
                    <input type="hidden" name="id_customer" id="id_customer" value="{{ $products["id_customer"] ?? "" }}">
                    <table id="list_buy" class="table table-condensed table-bordered" style="width:100%">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th class="text-center" style="width: 2%;"></th>
                            <th class="text-center" style="width: 35%;">Nama Produk</th>
                            <th class="text-center" style="width: 25%;">Harga (Rp.)</th>
                            <th class="text-center" style="width: 10%;">Jml</th>
                            <th class="text-center" style="width: 10%;">Diskon(%)</th>
                            <th class="text-center" style="width: 13%;">Total</th>
                            <th class="text-center" style="width: 5%;"><i class='fa fa-trash'></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <tr>
                            <td colspan="5" class="text-right">Sub Total</td>
                            <td class="text-right">
                            <div id="subtotal">{{ isset($products["summary"]["subtotal"]) ? number_format($products["summary"]["subtotal"], 0, '','.') : "" }}</div>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-right">
                            <div class="form-group row">
                                <span class="col-sm-10 col-md-11 col-lg-11 col-form-label text-right">Diskon(%)</span>
                                <div  class="col-sm-2 col-md-1 col-lg-1">
                                    <input type="text" class="form-control payment_discount text-center" name="payment_discount" onkeypress="return isDecimal(event, this)" value="{{ $products["summary"]["payment_discount"] ?? "" }}" placeholder="%">
                                </div>
                            </div>
                            </td>
                            <td class="text-right">
                            <div id="total_discount">{{ isset($products["summary"]["payment_discount_amount"]) ? number_format($products["summary"]["payment_discount_amount"], 0, '','.') : "" }}</div>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-right"><span class="text-primary"><strong>Total Tagihan</strong></span></td>
                            <td class="text-right">
                                <strong><div id="total_due" class="m-0 font-weight-bold text-primary">{{ isset($products["summary"]["total"]) ? number_format($products["summary"]["total"], 0, '','.') : "" }}</div></strong>
                            </td>
                            <td></td>
                        </tr>
                    </tbody>
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="notification" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <p id="notif_msg"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">OK</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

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
                }
            });		
		});

        $('#head_id_customer').on('select2:select', function (e) {
		  	var data = e.params.data;

            $("#id_customer").val(data.id);
            $.ajax({
                url: "{{ route('customerGetRank') }}", 
                type: "post",
                dataType: "json",
                data: {
                    id_office : $("#id_office").val(),
                    id_customer : data.id,
                    _token: '{{ csrf_token() }}'
                },
                success: function(result){
                    if(result.data){
                        var text = "<strong>" + data.text + "</strong><br>Ranking <strong>" + result.data.rank + "</strong> pembelian bulan " + result.data.period_month + " dengan total invoice Rp." + result.data.amount;
                        $('#button_rank').data('text', text);
                    } else {
                        $('#button_rank').data('text', "");                        
                    }
                }
            });
		});        
    });

    function showDetailRank(elm){
		$("#notif_msg").html($(elm).data("text"));
		$("#notification").modal("show");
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