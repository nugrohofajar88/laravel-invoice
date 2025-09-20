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
                <input type="hidden" id="total_cart" value="{{ $products['summary']['total'] ?? 0 }}">
                <span style="position: relative; display: inline-block;" class="text-primary"><i class="fa fa-shopping-cart" style="font-size: 24px;"></i> Rp. 
                    @if (count($products['cart']) > 0)
                        {{ number_format($products['summary']['total'], 0, ',', '.') }}                        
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
                <form name="checkout" id="checkout" method="post" action="{{ route('checkoutCart') }}" target="_self" enctype="multipart/form-data">
                    @csrf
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
                </form>
            </div>

            <div class="col-md-12" style="margin:10px 0px;">
                <form autocomplete="off" name="cart" id="cart" method="post" action="{{ route('updateCart') }}" target="_self" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="default_id_office" value="{{ auth()->user()->id_office }}">
                    <input type="hidden" name="id_office" id="id_office" value="{{ $products["id_office"] ?? auth()->user()->id_office }}">
                    <input type="hidden" name="id_customer" id="id_customer" value="{{ $products["id_customer"] ?? "" }}">
                    <table id="list_buy" class="table table-condensed table-bordered" style="width:100%">
                    <thead class="bg-gradient-primary text-white">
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
                        @if (isset($products['cart']) && count($products['cart']) > 0)
                            @php $i = 1; @endphp                        
                            @foreach ($products['cart'] as $row)
                                @php
                                    $amount = ($row["price"] * $row["qty"]) - (($row["discount"]/100) * ($row["price"] * $row["qty"]));
                                    $price = '';
                                    $html_qty = '';
                                    $hidden_discount = "hidden";
                                    $show_discount = $row["discount"];

                                    if ($row["options"]["type"] == 2) {
                                        $selected_easy = ($row["price"] == $row["price_option"]["easy"]) ? "selected" : "";
                                        $selected_med = ($row["price"] == $row["price_option"]["medium"]) ? "selected" : "";
                                        $selected_diff = ($row["price"] == $row["price_option"]["difficult"]) ? "selected" : "";
                                        $selected_min = ($row["price"] == $row["price_option"]["per_minute"]) ? "selected" : "";
                                        $readonly = ($selected_min == "selected") ? "" : "readonly";

                                        $price = '
                                            <div class="form-group row" style="margin-bottom: 0px;">
                                                <select name="price[]" class="form-control input-sm price col-sm-8">
                                                    <option value="'.$row["price_option"]["easy"].'" '.$selected_easy.'>'.number_format($row["price_option"]["easy"], 0, "", ".").' (Easy)</option>
                                                    <option value="'.$row["price_option"]["medium"].'" '.$selected_med.'>'.number_format($row["price_option"]["medium"], 0, "", ".").' (Medium)</option>
                                                    <option value="'.$row["price_option"]["difficult"].'" '.$selected_diff.'>'.number_format($row["price_option"]["difficult"], 0, "", ".").' (Difficult)</option>
                                                    <option value="'.$row["price_option"]["per_minute"].'" '.$selected_min.'>'.number_format($row["price_option"]["per_minute"], 0, "", ".").' (Per menit)</option>
                                                </select>
                                                <div class="col-sm-4">
                                                    <input type="text" class="form-control minute" name="minute['.$row["guid"].']" placeholder="Menit" '.$readonly.' value="'.$row["minute"].'">
                                                </div>
                                            </div>
                                        ';

                                        if ($selected_min == "selected") {
                                            $amount = ($row["price"] * $row["minute"] * $row["qty"]) - (($row["discount"]/100) * ($row["price"] * $row["minute"] * $row["qty"]));
                                        }

                                        $hidden_discount = "text";
                                        $show_discount = "";
                                    } else {
                                        $price = '<input type="hidden" name="price[]" class="form-control input-sm price" value="'.$row["price"].'">
                                            '.number_format($row["price"], 0, "", ".");
                                        $amount = ($row["price"] * $row["qty"]) - (($row["discount"]/100) * ($row["price"] * $row["qty"]));
                                    }

                                    if (isset($row["qty_left"]) && $row["qty_left"] > 0) {
                                        $html_qty = '<select class="custom-select qty" name="qty[]" style="text-align:right;">';
                                        for ($j = 1; $j <= $row["qty_left"]; $j++) {
                                            $selected = ($j == $row["qty"]) ? "selected" : "";
                                            $html_qty .= '<option value="'.$j.'" '.$selected.'>'.$j.'</option>';
                                        }
                                        $html_qty .= '</select>';
                                    } else {
                                        $html_qty = '<input type="text" name="qty[]" class="form-control input-sm qty qty_input text-right" value="'.number_format($row["qty"], 2, ".", "").'" onkeypress="return isDecimal(event, this)" onchange="verifyQty(this)">';
                                    }
                                @endphp

                                <tr class="item">
                                    <td class="middle-text">
                                        {{ $i }}
                                        <input type="hidden" name="guid[]" class="form-control input-sm guid" value="{{ $row['guid'] }}">
                                        <input type="hidden" name="id[]" class="form-control input-sm id" value="{{ $row['id'] }}">
                                    </td>
                                    <td class="middle-text">{{ $row['name'] }}</td>
                                    <td class="middle-text text-right">{!! $price !!}</td>
                                    <td class="middle-text">{!! $html_qty !!}</td>
                                    <td class="middle-text text-center">
                                        <input type="{{ $hidden_discount }}" name="discount[]" class="form-control input-sm discount" onkeypress="return isDecimal(event, this)" value="{{ $row['discount'] }}" style="text-align: center;">
                                        {{ $show_discount }}
                                    </td>
                                    <td class="middle-text text-right">
                                        <input type="hidden" name="amount[]" class="form-control input-sm amount" value="{{ $amount }}">
                                        <span class="amount_text">{{ number_format($amount, 0, '', '.') }}</span>
                                    </td>
                                    <td class="middle-text text-center">
                                        <input type="checkbox" class="checkbox guid_delete" name="guid_delete[]" value="{{ $row['guid'] }}">
                                    </td>
                                </tr>

                                @php $i++; @endphp
                            @endforeach
                        @endif
                        
                        <tr>
                            <td colspan="5" class="text-right">Sub Total</td>
                            <td class="text-right">
                            <div id="subtotal">{{ isset($products["summary"]["subtotal"]) ? number_format($products["summary"]["subtotal"], 0, '','.') : "" }}</div>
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

                <div class="row">
                    <div class="col-12">
                        <br>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light btn-icon-split mr-2" id="resetchange">
                                <span class="icon text-white-50">
                                    <i class="fas fa-sync"></i>
                                </span>
                                <span class="text">Clear Data</span>
                            </button>

                            <button type="button" class="btn btn-warning btn-icon-split mr-2" id="savechange">
                                <span class="icon text-white-50">
                                    <i class="fas fa-check"></i>
                                </span>
                                <span class="text">Update Data</span>
                            </button>

                            <button type="button" class="btn btn-primary btn-icon-split" id="gotopayment">
                                <span class="icon text-white-50">
                                    <i class="fas fa-shopping-cart"></i>
                                </span>
                                <span class="text">Checkout</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable custom-height-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Tambah Item</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div>
            <form>
                <div class="form-group row text-sm-right text-left">
                    <label for="product_type" class="col-sm-2 col-form-label font-weight-bold">Jenis Produk :</label>
                    <div class="col-sm-4">
                        <select name="product_type" id="product_type" class="form-control">
                          <option value="">--All--</option>
                          <option value="1">Plat</option>
                          <option value="2">Jasa Cutting</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row text-sm-right text-left">
                    <label for="name_plat" class="col-sm-2 col-form-label font-weight-bold">Nama Produk :</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" id="name_plat" placeholder="Jenis Plat">
                    </div>
                </div>
                <div class="form-group row text-sm-right text-left">
                    <label for="size" class="col-sm-2 col-form-label font-weight-bold">Ukuran :</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" id="size" placeholder="Ukuran">
                    </div>
                </div>
                <div class="form-group row text-sm-right text-left">
                    <label for="machine" class="col-sm-2 col-form-label font-weight-bold">Jenis Mesin :</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" id="machine" placeholder="Mesin">
                    </div>
                </div>
            </form>

            <form autocomplete="off" name="form" id="form_product">
                @csrf
                <table id="list_product" class="table table-bordered" style="width:100%">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="text-center" style="width: 5%;"></th>
                        <th class="text-center" style="width: 25%;">Nama Produk</th>
                        <th class="text-center" style="width: 10%;">Ukuran</th>
                        <th class="text-center" style="width: 10%;">Qty</th>
                        <th class="text-center" style="width: 15%;">Mesin</th>
                        <th class="text-center" style="width: 20%;">Harga</th>
                        <th class="text-center" style="width: 10%;">Disc.</th>
                        <th class="text-center" style="width: 5%;"></th>
                    </tr>
                </thead>
                </table>
            </form>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-cancel" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" onclick="addToCart(this)">Tambah</button>
      </div>
    </div>
  </div>
</div>

{{-- Button trigger tambah order --}}
<div class="fab-wrapper">
    <span class="fab-label">Tambah Barang</span>
    <button class="btn btn-primary btn-lg rounded-circle shadow fab" onclick="showProducModal()">
        <i class="fa fa-plus"></i>
    </button>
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

                    var id_customer = $("#id_customer").val();
                    if(id_customer.length > 0){
                        $('#head_id_customer').val(id_customer).trigger('change');
                    }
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

        table = $('#list_product').DataTable({
            processing: true,
            autoWidth: false,
            paging: false,       // <<-- paging dimatikan
            searching: true,     // optional, bisa tetap search
            info: false,
            dom: 'lrtip', //default: 'lfrtip' (ada f = filter bawaan)
            ajax: {
                url: "{{ route('getProductLists') }}",
                data: function (d) {
                    d.id_office    = $("#id_office").val();
                }
            },
            columns: [
	            { 
                    data: "type",
                    className: "text-center",
                    render: function (data, type, row, meta) {
                        if (type === 'display') {
                            // isi awal (sementara) → nanti di-update lewat event
                            return meta.row + 1;
                        }
                        return data; // tetap simpan value asli buat search/sort
                    }
                },
	            { data: "name_plat", className: "" },
	            { data: "size", className: "size text-center" },
	            { data: "qty", className: "qty_col size text-center"},
	            { data: "machine", className: "machine"},
	            { data: "price", className: "price size text-right"},
	            { data: "discount", className: "discount_col size text-center"},
	            { data: "id", className: "size text-center",
	            	createdCell: function (nTd, sData, oData, iRow, iCol) {
			            $(nTd).html(""+
			            	"<input type='checkbox' class='checkbox id_product' name='id_product[]' value='"+oData.id+"' >"+
			            	"<input type='checkbox' class='checkbox type_product' name='type_product[]' value='"+oData.type+"' style='display:none;' >"+
			            	"<input type='checkbox' class='checkbox name_product' name='name_product[]' value='"+oData.name_plat + '_' + oData.size+ '_' + oData.qty +"' style='display:none;' >"
			            );
			        }, orderable: false
	            },
	        ],
        });  

        table.on('order.dt search.dt', function () {
            table.column(0, { search: 'applied', order: 'applied' })
                .nodes()
                .each(function (cell, i) {
                    cell.innerHTML = (i + 1);  
                });
        }).draw();

        
        $('#product_type').on('change', function () {
	    	clearProductSelection();
	    	
	    	var value = $(this).find("option:selected").val();
	    	if(value == 1) {
				$("#machine").prop("disabled", true);
	    	}
	    	else{
				$("#machine").prop("disabled", false);
	    	}

			if ( table.column(0).search() !== value ) {
				table
				.column(0)
				.search( value )
				.draw();
			}
		});
        $('#name_plat').on('keyup change', function () {
	    	clearProductSelection();
			if ( table.column(1).search() !== this.value ) {
				table
				.column(1)
				.search( this.value )
				.draw();
			}
		});

	    $('#size').on('keyup change', function () {
	    	clearProductSelection();
			if ( table.column(2).search() !== this.value ) {
				table
				.column(2)
				.search( this.value )
				.draw();
			}
		});

		$('#machine').on('keyup change', function () {
			clearProductSelection();
			if ( table.column(4).search() !== this.value ) {
				table
				.column(4)
				.search( this.value )
				.draw();
			}
		});

        $('.money').mask('000.000.000.000.000', {reverse: true});
        $('.discount').mask('##0', {
            reverse: true,
            translation: { '#': { pattern: /[0-9]/, optional: true } }
        });


        $(".qty_input").on("keyup", function(evt) {
        	recalculate();
        });

        $('.minute').on('keyup change', function () {
			recalculate();			
		});

		$('.qty').on('change', function () {
			recalculate();			
		});

		$('.discount').on('keyup change', function () {
            if ($(this).val().length > 1 && $(this).val().startsWith("0")) {
                $(this).val($(this).val().replace(/^0+/, '')); 
            }

            let val = parseInt($(this).val()) || 0;

            if (val > 100) {
                $(this).val(100); // kalau lebih dari 100 → paksa jadi 100
            } else if (val < 0) {
                $(this).val(0);   // kalau minus → paksa jadi 0
            }
			recalculate();			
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

        $('.price').on('change', function () {
			var index = $(this).find("option:selected").index();
			if(index == 3){
				$(this).closest("td").find("input.minute").prop("readonly", false);
			}else{
				$(this).closest("td").find("input.minute").val("");
				$(this).closest("td").find("input.minute").prop("readonly", true);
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

        $("#resetchange").on("click", function() {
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
                        url: "{{ route('destroyCart') }}",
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
        });

        $("#savechange").on("click", function() {
            $("#cart").submit();
        });

        $("#gotopayment").on("click", function(){
            let id_office = $("#id_office").val();
            let id_customer = $("#id_customer").val();

            if(id_office.length == 0 || id_customer.length == 0){
                $("#notif_msg").html('Kantor Cabang dan Customer tidak boleh kosong!');
                $("#notification").modal('show');
            }
            else if($("#total_cart").val() == 0){
                $("#notif_msg").html('Belum ada produk yang dipilih!');
                $("#notification").modal('show');
            }
            else{
                $("#checkout").submit();
            }
        })
    });

    function showDetailRank(elm){
		$("#notif_msg").html($(elm).data("text"));
		$("#notification").modal("show");
	}

    function clearProductSelection() {
		$("input[type=checkbox]").each(function() {
		   $(this).prop("checked", false);
		});
	}

    function showProducModal() {
        resetProductFilter() ;
        clearProductSelection();
        var table = $('#list_product').DataTable();
        table.clear();   // hapus semua row lama
        table.ajax.reload();
        $('#staticBackdrop').modal('show');
    }

    function resetProductFilter() {
        table.search('').columns().search('').draw();

        $('#product_type').val('');
        $('#name_plat').val('');
        $('#size').val('');
        $('#machine').val('');
        $("#machine").prop("disabled", false);
    }

    function addToCart(elm) {
        var originalHtml = $(elm).html();

        $(elm).prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Loading...');

        $("#staticBackdrop .close").hide();
        $("#staticBackdrop .btn-cancel").prop("disabled", true);

        $(".id_product").each(function(i, obj) {
		   if($(this).is(":checked")){		   	
		   	var currentCell = $(this).closest("td");
		   	var type = $(currentCell).find("input.type_product");
		   	$(type).prop("checked", true);
		   }
		});

        $.ajax({
            url: "{{ route('addToCart') }}",
            method: "POST",
            data: $("#form_product").serialize(),
            success: function (res) {
                var end = true;
                $.each(res.status, function (id, status) {
                    if (status === "max_stock_reached") {
                        $("#notif_msg").html(id + ' sudah mencapai stok maksimal!');
                        $("#notification").modal('show');
                        
                        end = false;              
                    }else if(status === "only_one_jasa_allowed"){
                        $("#notif_msg").html('Hanya boleh menambahkan 1 item jasa cutting!');
                        $("#notification").modal('show');

                        end = false; 
                    }
                });
                
                if(end){
                    location.reload();
                    $("#staticBackdrop").modal("hide");
                }
                
            },
            error: function (xhr) {
                alert("Terjadi kesalahan, coba lagi!");
            },
            complete: function () {
                // restore tombol
                $(elm)
                    .prop("disabled", false)
                    .html(originalHtml);

                $("#staticBackdrop .close").show();
                $("#staticBackdrop .btn-cancel").prop("disabled", false);
            }
        });
    }

    function recalculate() {
		var subtotal = 0;
		$('tr.item').each(function(index, elem) { 
			var td_price = $(this).find("td").eq(2);
			var td_qty = $(this).find("td").eq(3);
			var td_disc = $(this).find("td").eq(4);
			var td_amount = $(this).find("td").eq(5);

			var price = $(td_price).find("input.price").val();
			var qty = $(td_qty).find("input.qty").val();
			if(qty == undefined){
				qty = $(td_qty).find("option:selected").val();
			}
			var disc = $(td_disc).find("input.discount").val();
			var disc_end = $("input.payment_discount").val();
			var min = 0;
			var amount = 0;
			var total_amount = 0;
			var total_discount = 0;

			if(qty.length == 0){qty = 0;}
			if(disc.length == 0){disc = 0;}
			if(disc_end.length == 0){disc_end = 0;}

			if(price == undefined) {
				price = $(td_price).find("select.price").find("option:selected").val();

				var index_price = $(td_price).find("select.price").find("option:selected").index();
				if(index_price == 3){	
					var min = $(td_price).find("input.minute").val();
					price = price * min;
				}
			}

			amount = price*qty;
			amount -= (disc/100*amount);

			subtotal = subtotal + amount;
			total_discount = disc_end / 100 * subtotal;

			total_amount = subtotal - total_discount;

			amount = Math.round(amount);
			subtotal = Math.round(subtotal);
			total_discount = Math.round(total_discount);
			total_amount = Math.round(total_amount);

			$(td_amount).find("input.amount").val(amount);
			$(td_amount).find("span").html(numberToCurrency(amount));

			$("#subtotal").html(numberToCurrency(subtotal));
			$("#total_discount").html(numberToCurrency(total_discount));
			$("#total_due").html(numberToCurrency(total_amount));
		});
	}

    function verifyQty(elm){
		var value = $(elm).val();
		value = (value * 1);

		if(value < 1){
            $("#notif_msg").html('Qty jasa potong minimal 1 meter persegi');
            $("#notification").modal('show');
			$(elm).val("1.00");
			$(elm).focus();
		}
		else{
			value = value.toFixed(2);
			$(elm).val(value);
		}
	}

    // reset form otomatis tiap modal ditutup
    $('#staticBackdrop').on('hidden.bs.modal', function () {
        $("#form_product")[0].reset();
    });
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