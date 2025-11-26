@extends('layouts/app')

@section('content')
<style type="text/css">
    
    /* Button tambah item */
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

    /* Modal tambah item */
    .custom-height-modal {
        height: 80vh;
        max-height: 80vh;
    }

    .custom-height-modal .modal-content {
        height: 100%;
    }

    .custom-height-modal .modal-body {
        overflow-y: auto;
        flex: 1 1 auto; /* penting agar bisa expand dan scroll */
    }

    /* Set lebar kolom modal-add-item persis sesuai persentase */
    #list_product {
        table-layout: fixed;   /* paksa tabel ikuti width yg ada di <th> */
        width: 100% !important;
    }

    #list_product th, 
    #list_product td {
        word-wrap: break-word; /* biar teks panjangnya turun baris */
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
            <div class="col-md-6 col-xs-12 text-right">
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row" style="display: block;">
            <div class="col-md-12 m-0 font-weight-bold text-gray-900">
                <div class="form-group row">
                    <label for="id_office" class="col-md-1 col-form-label">Kantor</label>
                    <div class="col-md-11">
                        <input type="hidden" class="form-control" id="id_office" value="{{ $office->id ?? '' }}">
                        <input type="text" readonly class="form-control-plaintext m-0 font-weight-bold text-gray-900" value=": {{ $office->name ?? '' }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="id_customer" class="col-md-1 col-form-label">Customer</label>
                    <div class="col-md-11">
                        <input type="hidden" class="form-control" id="id_customer" value="{{ $customer->id ?? '' }}">
                        <input type="text" readonly class="form-control-plaintext m-0 font-weight-bold text-gray-900" value=": {{ $customer->name ?? '' }}">
                    </div>
                </div>

            </div>

            <div class="col-md-12" style="margin:10px 0px;">
                <form autocomplete="off" name="cart" id="cart" method="post" action="{{ route('paymentCart') }}" target="_self" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="default_id_office" value="{{ auth()->user()->id_office }}">
                    <input type="hidden" name="id_office" id="id_office" value="{{ $office->id }}">
                    <input type="hidden" name="id_customer" id="id_customer" value="{{ $customer->id }}">
                    <table id="list_buy" class="table table-condensed table-bordered" style="width:100%">
                    <thead class="bg-gradient-primary text-white">
                        <tr>
                            <th class="text-center" style="width: 2%;"></th>
                            <th class="text-center" style="width: 40%;">Nama Produk</th>
                            <th class="text-center" style="width: 25%;">Harga (Rp.)</th>
                            <th class="text-center" style="width: 10%;">Jml</th>
                            <th class="text-center" style="width: 10%;">Diskon(%)</th>
                            <th class="text-center" style="width: 13%;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($products['cart']) && count($products['cart']) > 0)
                            @php $i = 1; @endphp                        
                            @foreach ($products['cart'] as $row)
                                @php
                                    $show_discount = $row["discount"];

                                    if ($row["options"]["type"] == 2) {
                                        $show_discount = "";

                                        $price = number_format($row["price"], 0, "", ".") . " ";
                                        $price .= ($row["price"] == $row["price_option"]["easy"]) ? "(easy)" : "";
                                        $price .= ($row["price"] == $row["price_option"]["medium"]) ? "(medium)" : "";
                                        $price .= ($row["price"] == $row["price_option"]["difficult"]) ? "(difficult)" : "";
                                        $price .= ($row["price"] == $row["price_option"]["per_minute"]) ? "(" . $row["minute"] . " menit)" : "";

                                        if (!empty($row["minute"]) && $row["minute"] > 0) {
                                            $amount = ($row["price"] * $row["minute"] * $row["qty"]) - (($row["discount"]/100) * ($row["price"] * $row["minute"] * $row["qty"]));
                                        }
                                        else {
                                            $amount = ($row["price"] * $row["qty"]) - (($row["discount"]/100) * ($row["price"] * $row["qty"]));
                                        }
                                    } else {
                                        $price = number_format($row["price"], 0, "", ".");
                                        $amount = ($row["price"] * $row["qty"]) - (($row["discount"]/100) * ($row["price"] * $row["qty"]));
                                    }

                              
                                @endphp

                                <tr class="item">
                                    <td class="middle-text">
                                        {{ $i }}
                                        <input type="hidden" name="guid[]" class="form-control input-sm guid" value="{{ $row['guid'] }}">
                                        <input type="hidden" name="id[]" class="form-control input-sm id" value="{{ $row['id'] }}">
                                    </td>
                                    <td class="middle-text">{{ $row['name'] }}</td>
                                    <td class="middle-text text-right">{{ $price }}</td>
                                    <td class="middle-text text-center">{{ $row["qty"] * 1 }}</td>
                                    <td class="middle-text text-center">{{ $row['discount'] }}</td>
                                    <td class="middle-text text-right"><span class="amount_text">{{ number_format($amount, 0, '', '.') }}</span></td>
                                </tr>

                                @php $i++; @endphp
                            @endforeach
                        @endif
                        
                        <tr>
                            <td colspan="5" class="text-right">Sub Total</td>
                            <td class="text-right">
                            <div id="subtotal">{{ isset($products["summary"]["subtotal"]) ? number_format($products["summary"]["subtotal"], 0, '','.') : "" }}</div>
                            </td>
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
                        </tr>
                        <tr>
                            <td colspan="5" class="text-right"><span class="text-primary"><strong>Total Tagihan</strong></span></td>
                            <td class="text-right">
                                <strong><div id="total_due" class="m-0 font-weight-bold text-primary">{{ isset($products["summary"]["total"]) ? number_format($products["summary"]["total"], 0, '','.') : "" }}</div></strong>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-right middle-text">
                                <div class="form-group clearfix" style="margin-bottom: 0px;">
                                    <div class="icheck-primary d-inline">
                                    <label>
                                        Bayar
                                    </label>
                                    </div>
                                    <div class="icheck-primary d-inline">(
                                    <input type="checkbox" id="is_dp" name="is_dp" value="1">
                                    <label for="is_dp" style="font-weight: normal !important;">
                                        DP
                                    </label>
                                    )
                                    </div>
                                </div>
                            </td>
                            <td>
                                <input type="text" class="form-control text-right money" name="total_paid" id="paid" value="<?php echo number_format($products["summary"]["total"], 0, ',','.');?>">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-right middle-text"><strong>Metode :</strong></td></td>
                            <td>
                                <select name="payment_method" class="form-control"  id="payment_method">
                                    <option value="2">TRANSFER</option>
                                    <option value="1">CASH</option>
                                    <option value="0">PAY LATER</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="price middle-text text-right">File Lampiran Pembayaran:</td></td>
                            <td class="middle-text">
                                <button type="button" class="btn btn-block btn-success btn-sm" onclick="addFile()"><i class="fas fa-plus"></i> Add </button>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6">
                                <div class='file_container'>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                    </table>
                </form>

                <div class="row">
                    <div class="col-12">
                        <br>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary btn-icon-split mr-2" id="backtocart">
                                <span class="text">Back</span>
                            </button>

                            <button type="button" class="btn btn-primary btn-icon-split" id="savepayment">
                                <span class="text">Submit</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


{{-- Modal notif --}}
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
    let table;
    $(document).ready(function() {
        $('.money').mask('000.000.000.000.000', {reverse: true});
        $('.payment_discount').mask('##0', {
            reverse: true,
            translation: { '#': { pattern: /[0-9]/, optional: true } }
        });

		$('.payment_discount').on('keyup change', function () {
            let val = parseInt($(this).val()) || 0;

            if ($(this).val().length > 1 && $(this).val().startsWith("0")) {
                $(this).val($(this).val().replace(/^0+/, '')); 
            }

            if (val > 100) {
                $(this).val(100); // kalau lebih dari 100 → paksa jadi 100
            } else if (val < 0) {
                $(this).val(0);   // kalau minus → paksa jadi 0
            }
			recalculate();			
		});

        $(".qty_input").on("blur", function() {
            let val = parseFloat($(this).val()) || 0;
            if(val < 1) val = 1;
            $(this).val(val.toFixed(2));
        });


        $("#form_product").on("submit", function(e) {
            e.preventDefault(); 
        });

        $("#backtocart").on("click", function(e) {
            e.preventDefault();
            window.location.href = "{{ route('ordersCreate') }}";
        });

        $("#savepayment").on("click", function(){
            $("#cart").submit()
        })
    });

    function recalculate() {
		var subtotal = $("#subtotal ").html().replace(/\./g, '') * 1;
        var disc_end = $("input.payment_discount").val();
        var total_discount = 0;
        var total_amount = 0;
        if(disc_end.length == 0){
            disc_end = 0;
        }
        
        total_discount = disc_end / 100 * subtotal;
        total_amount = subtotal - total_discount;

        total_discount = Math.round(total_discount);
        total_amount = Math.round(total_amount);

        $("#total_discount").html(numberToCurrency(total_discount));
        $("#total_due").html(numberToCurrency(total_amount));
        $("#paid").val(numberToCurrency(total_amount));
	}

    function addFile(){
        var uniqueId = 'custmFile_' + Date.now();
        var html = ''+
            '<div class="input-group row_file" style="margin: 5px 0;">'+
            '   <div class="custom-file">'+
            '       <input type="file" class="custom-file-input" id="'+uniqueId+'" name="files[]" onchange="showFileName(this)">'+
            '       <label class="custom-file-label" for="'+uniqueId+'">Choose file</label>'+
            '   </div>'+
            '   <div class="input-group-append">'+
            '       <button class="btn btn-warning" type="button" onclick="removeFile(this)">'+
            '           <i class="fas fa-times-circle"></i> <span>Cancel</span>'+
            '       </button>'+
            '   </div>'+
            '</div>';


        $(".file_container").append(html);
	}

	function removeFile(elm){
		var row = $(elm).closest("div.row_file");
		$(row).remove();
	}

	function showFileName(elm){
		var fileName = $(elm).val().split("\\").pop();
		$(elm).siblings(".custom-file-label").addClass("selected").html(fileName);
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